<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Work out what each plot's four sides abut, from the traced layout geometry.
 *
 * Two plots that share an edge are neighbours; an edge shared with nothing faces
 * a road, park or boundary. That means the adjoining plot numbers — the tedious
 * part — never have to be typed, and a human only describes the OPEN sides.
 *
 * Side naming is from the buyer's point of view, standing on the approach road
 * looking into the plot:
 *
 *                  rear
 *           ┌──────────────┐
 *      left │     PLOT     │ right
 *           └──────────────┘
 *                 front            <- the road
 *
 * The traced polygon is built as four corners in (along-row, across-row) space,
 * so edges 0 and 2 are the two across-row ends (front/rear) and edges 1 and 3
 * are the along-row sides (left/right). Which end is the FRONT is decided by
 * which one has no adjoining plot — a plot must reach a road.
 *
 *   php spark plots:derive-sides 2            # dry run, prints what it found
 *   php spark plots:derive-sides 2 --write    # save it
 *   php spark plots:derive-sides 2 --write --force   # also overwrite manual edits
 */
class DerivePlotSides extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'plots:derive-sides';
    protected $description = 'Derive each plot\'s adjoining sides (neighbour plot / open) from the traced layout.';
    protected $usage       = 'plots:derive-sides <projectId> [--write] [--force]';

    /** Edge midpoints closer than this (map units) are the same boundary. */
    private const MIDPOINT_TOL = 2.5;

    public function run(array $params)
    {
        // CI4 pulls --flags out of $params and into CLI::getOption().
        $projectId = (int) ($params[0] ?? 0);
        $write     = (bool) CLI::getOption('write');
        $force     = (bool) CLI::getOption('force');

        if ($projectId <= 0) {
            CLI::error('Usage: php spark plots:derive-sides <projectId> [--write] [--force]');
            return;
        }

        $db   = db_connect();
        $rows = $db->table('project_plots')
            ->select('id, plot_no, map_poly, sides_source')
            ->where('project_id', $projectId)
            ->where('map_poly IS NOT NULL', null, false)
            ->where('map_poly !=', '')
            ->get()->getResultArray();

        if (empty($rows)) {
            CLI::error("Project {$projectId} has no plots with map geometry. Import a layout map first.");
            return;
        }
        CLI::write('Plots with geometry: ' . count($rows), 'cyan');

        // ── parse polygons ──────────────────────────────────────────────────
        $plots = [];
        $skipped = 0;
        foreach ($rows as $r) {
            $pts = [];
            foreach (preg_split('/\s+/', trim((string) $r['map_poly'])) as $pair) {
                if ($pair === '') { continue; }
                [$x, $y] = array_map('floatval', explode(',', $pair));
                $pts[] = [$x, $y];
            }
            if (count($pts) !== 4) { $skipped++; continue; }
            $plots[$r['plot_no']] = ['id' => (int) $r['id'], 'pts' => $pts, 'src' => $r['sides_source']];
        }
        if ($skipped > 0) {
            CLI::write("  {$skipped} plot(s) skipped — polygon is not four-sided.", 'yellow');
        }

        // ── index every edge midpoint, then match shared boundaries ─────────
        $grid = 6.0;
        $buckets = [];
        foreach ($plots as $no => $p) {
            foreach ($this->edges($p['pts']) as $i => $e) {
                $m = $this->mid($e);
                $key = ((int) round($m[0] / $grid)) . ':' . ((int) round($m[1] / $grid));
                $buckets[$key][] = ['no' => $no, 'i' => $i, 'm' => $m, 'len' => $this->len($e)];
            }
        }

        $nbr = [];   // plot_no => [edgeIndex => neighbour plot_no]
        foreach ($buckets as $key => $items) {
            [$gx, $gy] = array_map('intval', explode(':', $key));
            $cand = [];
            for ($dx = -1; $dx <= 1; $dx++) {
                for ($dy = -1; $dy <= 1; $dy++) {
                    foreach ($buckets[($gx + $dx) . ':' . ($gy + $dy)] ?? [] as $c) { $cand[] = $c; }
                }
            }
            foreach ($items as $a) {
                foreach ($cand as $b) {
                    if ($a['no'] === $b['no']) { continue; }
                    $d = hypot($a['m'][0] - $b['m'][0], $a['m'][1] - $b['m'][1]);
                    if ($d > self::MIDPOINT_TOL) { continue; }
                    // Comparable edge lengths — guards a long boundary being
                    // matched to a short one that merely starts near it.
                    if (abs($a['len'] - $b['len']) > max(4.0, 0.25 * max($a['len'], $b['len']))) { continue; }
                    $nbr[$a['no']][$a['i']] = $b['no'];
                }
            }
        }

        // ── name the sides and build the update ─────────────────────────────
        $sides = ['front', 'rear', 'left', 'right'];
        $stats = ['plot' => 0, 'open' => 0];
        $ambiguous = ['both_ends_open' => [], 'fronts_a_side' => [], 'landlocked' => []];
        $manualSkipped = [];
        $updates = [];

        foreach ($plots as $no => $p) {
            if (!$force && $p['src'] === 'manual') { $manualSkipped[] = $no; continue; }

            $mine = $nbr[$no] ?? [];

            // A plot must reach a road, so the FRONT is an open edge.
            // Edges 0 and 2 are the across-row ends — normally one of those.
            $openEnds  = array_values(array_filter([0, 2], static fn($e) => !isset($mine[$e])));
            $openSides = array_values(array_filter([1, 3], static fn($e) => !isset($mine[$e])));

            if (count($openEnds) === 1) {
                $frontEdge = $openEnds[0];                 // the usual case
            } elseif (count($openEnds) === 2) {
                // A standalone row, open at both ends. Fall back to edge 2 —
                // the end the plot number is printed nearest, i.e. the road
                // side on this drawing — and flag it for review.
                $frontEdge = 2;
                $ambiguous['both_ends_open'][] = $no;
            } elseif (!empty($openSides)) {
                // Built on at both ends: this is a corner/end plot whose access
                // is along its side, so the frame rotates 90°.
                $frontEdge = $openSides[0];
                $ambiguous['fronts_a_side'][] = $no;
            } else {
                // Enclosed on all four sides — real, but it needs a human.
                $frontEdge = 2;
                $ambiguous['landlocked'][] = $no;
            }
            $rearEdge = ($frontEdge + 2) % 4;

            // Standing on the road looking in: which along-row edge is on the left?
            $inward = $this->inwardNormal($p['pts'], $frontEdge);
            // In screen coords (y grows downward) this rotation yields the
            // viewer's left-hand side.
            $leftDir = [$inward[1], -$inward[0]];
            $centre  = $this->centroid($p['pts']);

            $sideEdges = array_values(array_diff([0, 1, 2, 3], [$frontEdge, $rearEdge]));
            $leftEdge = $rightEdge = null;
            foreach ($sideEdges as $ei) {
                $m = $this->mid($this->edges($p['pts'])[$ei]);
                $v = [$m[0] - $centre[0], $m[1] - $centre[1]];
                $dot = $v[0] * $leftDir[0] + $v[1] * $leftDir[1];
                if ($dot > 0) { $leftEdge = $ei; } else { $rightEdge = $ei; }
            }
            // Degenerate safety: if both landed on one side, split them.
            if ($leftEdge === null || $rightEdge === null) {
                $leftEdge = $sideEdges[0]; $rightEdge = $sideEdges[1];
            }

            $map = ['front' => $frontEdge, 'rear' => $rearEdge, 'left' => $leftEdge, 'right' => $rightEdge];
            $set = ['sides_source' => 'derived'];
            foreach ($sides as $s) {
                $ei = $map[$s];
                if (isset($mine[$ei])) {
                    $set["side_{$s}_type"] = 'plot';
                    $set["side_{$s}_ref"]  = $mine[$ei];
                    $stats['plot']++;
                } else {
                    // Open — a road, park or boundary. Left for a human to name;
                    // never guessed here.
                    $set["side_{$s}_type"] = null;
                    $set["side_{$s}_ref"]  = null;
                    $stats['open']++;
                }
            }
            $updates[] = ['id' => $p['id'], 'no' => $no, 'set' => $set];
        }

        // ── report ──────────────────────────────────────────────────────────
        CLI::write('');
        CLI::write('Adjoining plot sides found : ' . $stats['plot'], 'green');
        CLI::write('Open sides (road/park/wall): ' . $stats['open'], 'yellow');
        $notes = [
            'both_ends_open' => 'Open at both ends — front assumed to be the plot-number side',
            'fronts_a_side'  => 'Built on at both ends — treated as fronting its open side',
            'landlocked'     => 'NO open side found — needs a human decision',
        ];
        foreach ($notes as $k => $label) {
            if (empty($ambiguous[$k])) { continue; }
            $list = $ambiguous[$k];
            CLI::write($label . ': ' . count($list) . ' — '
                . implode(', ', array_slice($list, 0, 12)) . (count($list) > 12 ? ' …' : ''),
                $k === 'landlocked' ? 'red' : 'yellow');
        }
        if (!empty($manualSkipped)) {
            CLI::write('Left alone (edited by hand): ' . count($manualSkipped)
                . ' — pass --force to overwrite.', 'yellow');
        }

        CLI::write('');
        CLI::write('Sample:', 'cyan');
        foreach (array_slice($updates, 0, 6) as $u) {
            $bits = [];
            foreach ($sides as $s) {
                $bits[] = $s . '=' . ($u['set']["side_{$s}_ref"] ?? 'open');
            }
            CLI::write('   plot ' . str_pad($u['no'], 7) . implode('  ', $bits));
        }

        if (!$write) {
            CLI::write('');
            CLI::write('Dry run — nothing saved. Re-run with --write to store it.', 'yellow');
            return;
        }

        $db->transStart();
        foreach ($updates as $u) {
            $db->table('project_plots')->where('id', $u['id'])->update($u['set']);
        }
        $db->transComplete();

        CLI::write('');
        CLI::write($db->transStatus() === false
            ? 'FAILED — rolled back.'
            : 'Saved sides for ' . count($updates) . ' plot(s).', $db->transStatus() === false ? 'red' : 'green');
    }

    // ── small geometry helpers ──────────────────────────────────────────────

    private function edges(array $pts): array
    {
        $out = [];
        for ($i = 0; $i < count($pts); $i++) {
            $out[] = [$pts[$i], $pts[($i + 1) % count($pts)]];
        }
        return $out;
    }

    private function mid(array $e): array
    {
        return [($e[0][0] + $e[1][0]) / 2, ($e[0][1] + $e[1][1]) / 2];
    }

    private function len(array $e): float
    {
        return hypot($e[1][0] - $e[0][0], $e[1][1] - $e[0][1]);
    }

    private function centroid(array $pts): array
    {
        $x = $y = 0.0;
        foreach ($pts as $p) { $x += $p[0]; $y += $p[1]; }
        return [$x / count($pts), $y / count($pts)];
    }

    /** Unit vector from the given edge towards the middle of the plot. */
    private function inwardNormal(array $pts, int $edgeIndex): array
    {
        $m = $this->mid($this->edges($pts)[$edgeIndex]);
        $c = $this->centroid($pts);
        $v = [$c[0] - $m[0], $c[1] - $m[1]];
        $l = hypot($v[0], $v[1]) ?: 1.0;

        return [$v[0] / $l, $v[1] / $l];
    }
}
