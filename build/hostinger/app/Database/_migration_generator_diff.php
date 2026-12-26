<?php

// Step 1 of 2. Diffs a restored production database against the working dev
// database and writes diff.json. See DEPLOYMENT.md.
//
// Kept because migration_production_CURRENT.sql was GENERATED, not written:
// 10 tables, 42 columns and 18 indexes is too much to transcribe without a
// typo, and a typo here is a failed production deploy. Next time, restore the
// new dump and run these two again.
// Generates the consolidated migration by diffing tasklive (known-good, running
// the new code) against prodtest (a restore of production). Generated rather
// than hand-written: 43 columns and 10 tables is too many to transcribe without
// a typo, and a typo here is a failed production deploy.
$dsn = ['127.0.0.1','root',''];
$pdo = new PDO("mysql:host={$dsn[0]};charset=utf8mb4", $dsn[1], $dsn[2],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$LOCAL='tasklive'; $PROD='prodtest';

// Backup/scratch tables must never be recreated in production.
$skipTable = fn($t) => (bool) preg_match('/_bkp_|_bkp$|^tmp_|_tmp$/', $t);

$q = fn($sql, $p=[]) => (function($s){ $s->execute(); return $s; })($pdo->prepare($sql)) ;

// ── Missing tables ──────────────────────────────────────────────────────────
$st = $pdo->query("SELECT table_name FROM information_schema.tables
                    WHERE table_schema='$LOCAL' AND table_type='BASE TABLE'
                      AND table_name NOT IN (SELECT table_name FROM information_schema.tables WHERE table_schema='$PROD')
                    ORDER BY table_name");
$newTables = array_filter($st->fetchAll(PDO::FETCH_COLUMN), fn($t)=>!$skipTable($t));

// ── Missing columns on shared tables ────────────────────────────────────────
$st = $pdo->query("SELECT l.table_name AS table_name, l.column_name AS column_name, l.ordinal_position AS ordinal_position
                     FROM information_schema.columns l
                    WHERE l.table_schema='$LOCAL'
                      AND l.table_name IN (SELECT table_name FROM information_schema.tables WHERE table_schema='$PROD' AND table_type='BASE TABLE')
                      AND (SELECT COUNT(*) FROM information_schema.columns p
                            WHERE p.table_schema='$PROD' AND p.table_name=l.table_name AND p.column_name=l.column_name)=0
                    ORDER BY l.table_name, l.ordinal_position");
$newCols = $st->fetchAll(PDO::FETCH_ASSOC);

// ── Missing indexes on shared tables ────────────────────────────────────────
$st = $pdo->query("SELECT l.table_name AS table_name, l.index_name AS index_name, l.non_unique AS non_unique,
                          GROUP_CONCAT(CONCAT('`',l.column_name,'`') ORDER BY l.seq_in_index) AS cols
                     FROM information_schema.statistics l
                    WHERE l.table_schema='$LOCAL'
                      AND l.table_name IN (SELECT table_name FROM information_schema.tables WHERE table_schema='$PROD' AND table_type='BASE TABLE')
                      AND (SELECT COUNT(*) FROM information_schema.statistics p
                            WHERE p.table_schema='$PROD' AND p.table_name=l.table_name AND p.index_name=l.index_name)=0
                    GROUP BY l.table_name, l.index_name, l.non_unique
                    ORDER BY l.table_name, l.index_name");
$newIdx = $st->fetchAll(PDO::FETCH_ASSOC);

// Exact column DDL straight from the live definition.
function colDdl(PDO $pdo, string $db, string $tbl, string $col): string {
    $s = $pdo->prepare("SELECT column_type AS column_type, is_nullable AS is_nullable, column_default AS column_default, extra AS extra, column_comment AS column_comment
                          FROM information_schema.columns
                         WHERE table_schema=? AND table_name=? AND column_name=?");
    $s->execute([$db,$tbl,$col]);
    $r = $s->fetch(PDO::FETCH_ASSOC);
    $d = "`$col` {$r['column_type']}";
    if ($r['is_nullable']==='NO') $d .= ' NOT NULL';
    if ($r['column_default'] !== null) {
        $def = $r['column_default'];
        $d .= in_array(strtoupper($def), ['CURRENT_TIMESTAMP','current_timestamp()'], true) || str_contains($def,'CURRENT_TIMESTAMP')
            ? " DEFAULT $def" : " DEFAULT " . $pdo->quote($def);
    } elseif ($r['is_nullable']==='YES') { $d .= ' DEFAULT NULL'; }
    if ($r['extra'] && !str_contains($r['extra'],'DEFAULT_GENERATED')) $d .= ' ' . $r['extra'];
    elseif (str_contains((string)$r['extra'],'on update')) $d .= ' ON UPDATE CURRENT_TIMESTAMP';
    if ($r['column_comment'] !== '') $d .= " COMMENT " . $pdo->quote($r['column_comment']);
    return $d;
}
function createDdl(PDO $pdo, string $db, string $tbl): string {
    $r = $pdo->query("SHOW CREATE TABLE `$db`.`$tbl`")->fetch(PDO::FETCH_NUM);
    $ddl = $r[1];
    $ddl = preg_replace('/ AUTO_INCREMENT=\d+/', '', $ddl);
    return $ddl;
}

file_put_contents('/private/tmp/claude-501/-Volumes-Data-task/62a40129-9547-458a-aed3-a8f5379e6279/scratchpad/diff.json', json_encode([
    'tables'  => array_values($newTables),
    'columns' => $newCols,
    'indexes' => $newIdx,
    'ddl'     => array_combine($newTables, array_map(fn($t)=>createDdl($pdo,$LOCAL,$t), $newTables)),
    'coldefs' => array_map(fn($c)=>['t'=>$c['table_name'],'c'=>$c['column_name'],
                                     'ddl'=>colDdl($pdo,$LOCAL,$c['table_name'],$c['column_name'])], $newCols),
], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));

printf("tables: %d   columns: %d   indexes: %d\n", count($newTables), count($newCols), count($newIdx));
