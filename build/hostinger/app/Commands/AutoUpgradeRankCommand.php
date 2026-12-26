<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;
use App\Models\RankModel;
use App\Models\IncomeModel;
use App\Models\RankUpgradeModel;

class AutoUpgradeRankCommand extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'rank:auto-upgrade';
    protected $usage       = 'rank:auto-upgrade [--dry-run] [--users=1,2,3]';
    protected $options     = [
        '--dry-run' => 'Show who would be promoted and to what, without writing anything.',
        // Real-time use: a payment approval passes the buyer and their upline,
        // so a member who has just crossed a threshold is promoted at once
        // rather than at 00:01 — and only if that nightly cron is installed.
        '--users'   => 'Comma-separated user ids to evaluate (default: every eligible member).',
    ];
    protected $description = 'Automatically upgrades user ranks based on daily values (runs daily at 00:01am).';

    protected $userModel;
    protected $rankModel;
    protected $incomeModel;
    protected $rankUpgradeModel;

    public function run(array $params)
    {
        // Initialize models
        $this->userModel        = new UserModel();
        $this->rankModel        = new RankModel();
        $this->incomeModel      = new IncomeModel();
        $this->rankUpgradeModel = new RankUpgradeModel();

        $startTime = date('Y-m-d H:i:s');
        CLI::write("[{$startTime}] Starting automatic rank upgrade process...", 'yellow');

        $this->log("CRON START: rank:auto-upgrade triggered at {$startTime}", 'cron');

        // --- Fetch all ranks ---
        // Order by rank_value (actual seniority), NOT rank_id. rank_id order does
        // not match value order — e.g. the 'starter' rank (rank_value 3.00) was
        // added later with the highest rank_id (21) but is the LOWEST rank. Since
        // the upgrade loop steps to the next array element as "the next higher
        // rank", ordering by rank_id would treat starter as the rank above Crown
        // (18.00) and, because starter has zero thresholds, push every top-rank
        // user down into it. Ordering by rank_value places starter at the bottom
        // where it belongs, so no one is ever "upgraded" into a lower-value rank.
        //
        // PHASE 2 (P2-3): with more than one project live, `ranks` holds one
        // ladder PER PROJECT (rank_id is a global PK), so an unscoped findAll()
        // would return every project's ladder concatenated — and "the next array
        // element" could be another project's copy of the same level. Rank
        // PROGRESSION is global (a single INR ladder measured on business volume
        // combined across all projects; only the payout % is per project), so the
        // progression ladder is the canonical one: the default (first) project's.
        $db = db_connect();
        $defaultProjectId = (int) (db_connect()->table('projects')
            ->orderBy('id', 'ASC')->get(1)->getRow()->id ?? 0);

        // The ladder lives wherever the rank rows are. Asking for the first project's ladder found nothing once
        // that project was deleted or re-created, and the job then promoted nobody.
        $ladderProjectId = $this->rankModel->canonicalProjectId();

        $allRanks = $this->rankModel
            ->where('project_id', $ladderProjectId)
            ->orderBy('rank_value', 'asc')
            ->findAll();

        if (empty($allRanks)) {
            CLI::write('No ranks found in the database. Aborting.', 'red');
            $this->logError(
                action  : 'CRON ABORTED: rank:auto-upgrade — no ranks found.',
                errorMsg: 'RankModel::findAll() returned empty result.',
                module  : 'cron'
            );
            return;
        }

        // --- Fetch eligible users ---
        $builder = $this->userModel
            ->where('role_id !=', 1)
            ->where('status', 'active')
            ->where('verified >=', '3')
            ->where('verified !=', '5')
            ->where('verified !=', '11')
            // A plain investor has no rank: it starts when he is made a sub-broker.
            ->where("(broker_investor IS NULL OR broker_investor <> 'Investor' OR is_sub_broker = 1)", null, false)
            ->orderBy('id', 'ASC');

        // --users=1,2,3 narrows the run to those members (the same eligibility
        // rules still apply). Used by the approval hook for the buyer + upline.
        // CodeIgniter parses `--users 1,2` (space) natively; `--users=1,2` arrives
        // as an option literally named "users=1,2". Accept both.
        $usersRaw = (string) (CLI::getOption('users') ?: '');
        if ($usersRaw === '') {
            foreach (array_keys(CLI::getOptions()) as $k) {
                if (str_starts_with((string) $k, 'users=')) { $usersRaw = substr((string) $k, 6); break; }
            }
        }
        $onlyUsers = array_values(array_filter(array_map('intval', explode(',', $usersRaw))));
        if ($onlyUsers !== []) {
            $builder->whereIn('id', $onlyUsers);
        }
        $users = $builder->findAll();

        if (empty($users)) {
            CLI::write('No active users to process. Exiting.', 'red');
            $this->logError(
                action  : 'CRON WARNING: rank:auto-upgrade — no eligible users found.',
                errorMsg: 'User query returned empty result set.',
                module  : 'cron'
            );
            return;
        }

        // Rank drives commission %, so a rule change should be inspected before
        // it is armed. --dry-run reports intent and writes nothing.
        $dryRun = array_key_exists('dry-run', CLI::getOptions());
        if ($dryRun) {
            CLI::write('DRY RUN — no ranks, rewards or logs will be written.', 'yellow');
        }

        CLI::write('Found ' . count($users) . ' users to process.', 'cyan');

        $upgradedCount    = 0;
        $processedUserIds = [];

        foreach ($users as $user) {
            $userId        = $user['id'];
            $currentRankId = $user['rank_id'];
            // Team volume PER PROJECT — sales by this member and their whole
            // downline, in that project. Thresholds differ per project, and a
            // member qualifies by clearing ANY ONE of them with that project's
            // volume alone. Pooled volume is deliberately not used: ₹30 lakh on
            // each of two projects clears neither project's ₹55 lakh bar.
            $projectVolumes = [];
            foreach ($db->table('user_project_totals')
                        ->select('project_id, team_purchase')
                        ->where('user_id', $userId)->get()->getResultArray() as $t) {
                $projectVolumes[(int) $t['project_id']] = (float) $t['team_purchase'];
            }

            // Older accounts predate user_project_totals. Their maintained
            // aggregate is still authoritative until the next downline rebuild
            // writes the per-project rows, so do not strand them at a rank
            // merely because that backfill has not happened yet.
            if (empty($projectVolumes) && (float) ($user['total_team_purchase'] ?? 0) > 0) {
                $projectVolumes[$defaultProjectId] = (float) $user['total_team_purchase'];
            }

            // A sub-broker's rank counts only what came after his promotion (UserModel::startSubBroker).
            foreach ((array) json_decode((string) ($user['rank_base_volumes'] ?? ''), true) as $baseProject => $baseVolume) {
                if (isset($projectVolumes[(int) $baseProject])) {
                    $projectVolumes[(int) $baseProject] = max(0.0, $projectVolumes[(int) $baseProject] - (float) $baseVolume);
                }
            }

            $achievedRankId = 0;
            foreach ($allRanks as $all) {
                if ($this->rankModel->qualifyingProjectFor($projectVolumes, (float) $all->rank_value)) {
                    $achievedRankId = $all->rank_id;
                } else {
                    break;
                }
            }

            // A member's rank_id may point at ANY project's ladder (levels are
            // global, granted from whichever project's rows). Map it onto the
            // canonical ladder by level before locating their position on it.
            $canonicalRank = $this->rankModel->rowForProject((int) $currentRankId, $ladderProjectId);
            $currentRankIndex = $canonicalRank
                ? array_search((int) $canonicalRank->rank_id, array_column($allRanks, 'rank_id'))
                : false;

            if ($currentRankIndex === false) {
                // Legacy/imported accounts can have an empty or retired rank ID.
                // Treat them as being below the first configured level rather than
                // skipping them forever; the loop below will establish the base
                // rank and then promote only through levels they actually qualify for.
                CLI::write("User ID {$userId}: Invalid rank {$currentRankId}; recovering from base rank.", 'yellow');
                $currentRankId    = 0;
                $currentRankIndex = -1;
            }

            $lastPromotion = null;
            while (true) {
                $nextRankIndex = $currentRankIndex + 1;

                if (!isset($allRanks[$nextRankIndex])) break;

                $nextRank           = $allRanks[$nextRankIndex];
                $nextRankAwardValue = (int)$nextRank->award_in_inr;

                // UPGRADE ONLY — the loop climbs while the member qualifies and
                // never walks back down. Ranks are only ever lowered by an admin
                // acting deliberately.
                $qualified = $this->rankModel->qualifyingProjectFor(
                    $projectVolumes,
                    (float) $nextRank->rank_value
                );

                if ($qualified) {

                    $previousRankId = $currentRankId;
                    $newRankId      = $nextRank->rank_id;
                    $rewards        = $nextRank->rewards;
                    $rewardPic      = $nextRank->reward_pic;

                    if ($dryRun) {
                        CLI::write(sprintf(
                            '   WOULD PROMOTE user %-5s  %-24s -> %-24s  via project %d (volume %s >= %s)',
                            $userId,
                            $currentRankIndex >= 0
                                ? ($allRanks[$currentRankIndex]->rank_name ?? ('#' . $currentRankId))
                                : 'Unassigned',
                            $nextRank->rank_name,
                            $qualified['project_id'],
                            number_format($qualified['volume']),
                            number_format($qualified['threshold'])
                        ), 'green');
                        $upgradedCount++;
                        $currentRankId    = $newRankId;
                        $currentRankIndex = $nextRankIndex;
                        continue;
                    }

                    $updateSuccess = $this->userModel->updateRank($userId, $newRankId);

                    if ($updateSuccess) {
                        $existingRecord = $this->rankUpgradeModel
                            ->where('user_id', $userId)
                            ->where('previous_rank_id', $previousRankId)
                            ->where('new_rank_id', $newRankId)
                            ->first();

                        if ($existingRecord) {
                            if ($existingRecord['upgrade_mode'] == 'Manual') {
                                $result = $this->rankUpgradeModel->update($existingRecord['id'], ['upgrade_mode' => 'Auto']);
                                if ($result) {
                                    $this->incomeModel->save([
                                        'id_user'        => $userId,
                                        'project_id'     => $defaultProjectId, // P2-4: rank rewards are earned on volume combined across projects; booked against the canonical project.
                                        'income_type'    => 'reward',
                                        'income_details' => json_encode(['reward_id' => $newRankId, 'source_user_id' => $userId, 'rank_differential' => $currentRankId]),
                                        'income_amount'  => $nextRankAwardValue,
                                        'status'         => 'onhold'
                                    ]);
                                }
                            }
                        } else {
                            $result = $this->rankUpgradeModel->insert([
                                'user_id'          => $userId,
                                'previous_rank_id' => $previousRankId,
                                'new_rank_id'      => $newRankId,
                                'rewards'          => $rewards,
                                'reward_pic'       => $rewardPic,
                                'upgraded_by'      => $userId,
                                'upgrade_mode'     => 'Auto',
                                'comments'         => "Auto upgrade on project {$qualified['project_id']} team volume: {$qualified['volume']}"
                            ]);
                            if ($result) {
                                $this->incomeModel->save([
                                    'id_user'        => $userId,
                                    'project_id'     => $defaultProjectId, // P2-4: rank rewards are earned on volume combined across projects; booked against the canonical project.
                                    'income_type'    => 'reward',
                                    'income_details' => json_encode(['reward_id' => $newRankId, 'source_user_id' => $userId, 'rank_differential' => $currentRankId]),
                                    'income_amount'  => $nextRankAwardValue,
                                    'status'         => 'onhold'
                                ]);
                            }
                        }

                        $upgradedCount++;
                        CLI::write("User ID {$userId}: Upgraded from rank {$previousRankId} → {$newRankId}", 'green');

                        // Remember the highest rank reached this run; the member is
                        // told once, below, about where they ended up — not once per
                        // rung when a large volume clears several at a time.
                        $lastPromotion = ['rank' => $nextRank, 'via' => $qualified];

                        // --- Log each upgrade to activity_logs ---
                        $this->log(
                            action  : "CRON: Auto rank upgrade | User ID: {$userId} | Rank: {$previousRankId} → {$newRankId} | via project {$qualified['project_id']} volume {$qualified['volume']}",
                            module  : 'cron',
                            recordId: $userId
                        );

                        $currentRankId    = $newRankId;
                        $currentRankIndex = $nextRankIndex;

                    } else {
                        CLI::write("User ID {$userId}: Failed to update rank.", 'red');
                        $this->logError(
                            action  : "CRON FAILED: rank update failed for User ID: {$userId}",
                            errorMsg: "UserModel::updateRank() returned false for user {$userId}",
                            module  : 'cron',
                            recordId: $userId
                        );
                        break;
                    }
                } else {
                    break;
                }
            }

            // Tell the member where they ended up. Promotion changes their
            // commission %, and until now they found out by noticing the ladder
            // page had changed. Deduped per (member, rank): a re-run cannot
            // congratulate twice.
            if ($lastPromotion !== null && !$dryRun) {
                $inr = static function (float $n): string {
                    $d = (string) (int) round($n); $l = substr($d, -3); $r = substr($d, 0, -3);
                    return '₹' . ($r === '' ? $l : preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $r) . ',' . $l);
                };
                $rk = $lastPromotion['rank']; $via = $lastPromotion['via'];
                try {
                    (new \App\Models\NotificationModel())->notifyOnce((int) $userId, [
                        'project_id' => (int) $via['project_id'],
                        'title'      => 'Congratulations — you are now ' . $rk->rank_name,
                        'body'       => 'Your team volume of ' . $inr((float) $via['volume'])
                                      . ' has crossed the ' . $inr((float) $via['threshold'])
                                      . ' mark, and your rank has been upgraded to ' . $rk->rank_name
                                      . ' (' . rtrim(rtrim(number_format((float) $rk->rank_value, 2), '0'), '.') . '%).',
                        'kind'       => 'rank_upgraded',
                        'severity'   => 'success',
                        'link'       => site_url('income/rankupgrade'),
                        'created_by' => 0,
                    ], 'rank-upgraded-' . (int) $userId . '-' . (int) $rk->rank_id);
                } catch (\Throwable $e) {
                    log_message('error', 'rank:auto-upgrade notification failed for user ' . $userId . ': ' . $e->getMessage());
                }
            }

            // Backfill: mark older Manual upgrades as Auto if rank already achieved
            if ($dryRun) { continue; }   // writes reward income — never in a dry run
            $existingRecords = $this->rankUpgradeModel
                ->where('user_id', $userId)
                ->orderBy('id', 'DESC')
                ->findAll();

            foreach ($existingRecords as $er) {
                if (((int)$er['new_rank_id'] <= (int)$achievedRankId) && ($er['upgrade_mode'] == 'Manual')) {
                    $ranks  = $this->rankModel->where('rank_id', $er['new_rank_id'])->first();
                    $result = $this->rankUpgradeModel->update($er['id'], ['upgrade_mode' => 'Auto']);
                    if ($result) {
                        $this->incomeModel->save([
                            'id_user'        => $userId,
                            'project_id'     => $defaultProjectId, // P2-4: rank rewards are earned on volume combined across projects; booked against the canonical project.
                            'income_type'    => 'reward',
                            'income_details' => json_encode(['reward_id' => $ranks->rank_id, 'source_user_id' => $userId, 'rank_differential' => $er['new_rank_id']]),
                            'income_amount'  => $ranks->award_in_inr,
                            'status'         => 'onhold'
                        ]);
                    }
                }
            }

            $processedUserIds[] = $userId;
        }

        // --- Final summary log ---
        $endTime = date('Y-m-d H:i:s');
        $summary = "CRON COMPLETE: rank:auto-upgrade | Processed: " . count($processedUserIds) . " users | Upgraded: {$upgradedCount} | Finished: {$endTime}";

        CLI::write($summary, 'cyan');
        $this->log($summary, 'cron');
    }

    // -------------------------------------------------------------------------
    // Private Helpers — direct DB insert to avoid HTTP session dependency
    // -------------------------------------------------------------------------

    private function log(string $action, string $module, ?int $recordId = null, ?int $userId = null): void
    {
        \Config\Database::connect()->table('activity_logs')->insert([
            'user_id'    => $userId,
            'action'     => $action,
            'error_msg'  => null,
            'module'     => $module,
            'record_id'  => $recordId,
            'ip_address' => 'CRON',
            'user_agent' => 'CLI/Cron',
        ]);
    }

    private function logError(string $action, string $errorMsg, string $module, ?int $recordId = null, ?int $userId = null): void
    {
        \Config\Database::connect()->table('activity_logs')->insert([
            'user_id'    => $userId,
            'action'     => $action,
            'error_msg'  => $errorMsg,
            'module'     => $module,
            'record_id'  => $recordId,
            'ip_address' => 'CRON',
            'user_agent' => 'CLI/Cron',
        ]);
    }
}
