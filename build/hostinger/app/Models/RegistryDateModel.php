<?php namespace App\Models;

use CodeIgniter\Model;

class RegistryDateModel extends Model
{
    protected $table = 'registry_available_dates';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['project_id', 'available_date', 'is_available', 'process_name', 'time_slots'];
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation rules to ensure date is required and unique
    protected $validationRules = [
        // NOT is_unique on available_date alone: calendars are per project, so
        // two projects may legitimately offer the same date at different
        // offices. Uniqueness is (project_id, available_date) and is enforced by
        // the explicit lookup in RegistryController::toggleAvailability(), since
        // is_unique cannot express a composite key.
        'available_date' => 'required|valid_date',
        'is_available'   => 'required|in_list[0,1]',
        'process_name'   => 'required|max_length[100]',
    ];

    /**
     * One project's availability for a month, keyed by date.
     *
     * Registry slots belong to a PROJECT — each project registers at its own
     * office on its own dates. There is no calendar that applies to every
     * project: a slot is offered by exactly the project it was saved for, so a
     * member of project N sees N's dates and nothing else. Rows with no
     * project (legacy, project_id NULL) are not offered to anyone.
     *
     * @return array<string, array> ['YYYY-MM-DD' => $record]
     */
    public function getMonthlyAvailability(string $startDay, string $endDay, ?int $projectId = null): array
    {
        if ($projectId === null || $projectId <= 0) {
            return [];
        }

        $results = $this->where('available_date >=', $startDay)
                        ->where('available_date <=', $endDay)
                        ->where('project_id', $projectId)
                        ->findAll();

        $availabilityMap = [];
        foreach ($results as $record) {
            $availabilityMap[$record['available_date']] = $record;
        }

        return $availabilityMap;
    }

    /**
     * Every project's open dates for a month — the admin's "All Projects"
     * overview. Nothing is editable at this level; it shows, per date, which
     * projects have slots and how many, so the admin can see the whole month
     * before picking a project to edit.
     *
     * @return array<string, array<int, array>> ['YYYY-MM-DD' => [project_id => $record]]
     */
    public function getMonthlyOverview(string $startDay, string $endDay): array
    {
        $rows = $this->where('available_date >=', $startDay)
                     ->where('available_date <=', $endDay)
                     ->where('project_id IS NOT NULL')
                     ->where('is_available', 1)
                     ->orderBy('available_date', 'ASC')
                     ->orderBy('project_id', 'ASC')
                     ->findAll();

        $map = [];
        foreach ($rows as $r) {
            $map[$r['available_date']][(int) $r['project_id']] = $r;
        }

        return $map;
    }

    /**
     * The open date for a project on a given day, or null when that project
     * has none — another project's slot on the same day does not count.
     */
    public function openDateFor(int $projectId, string $date): ?array
    {
        return $this->where('available_date', $date)
                    ->where('is_available', 1)
                    ->where('project_id', $projectId)
                    ->first();
    }

    /**
     * Future open dates, keyed by project id then date → slots. Each project
     * gets only its own dates.
     *
     * @param  list<int> $projectIds projects that need a map (e.g. those with bookings on screen)
     * @return array<int, array<string, list<string>>>
     */
    public function futureDatesByProject(array $projectIds, string $fromDate): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $projectIds), static fn ($id) => $id > 0)));
        $map = array_fill_keys($ids, []);
        if ($ids === []) {
            return $map;
        }

        $rows = $this->where('available_date >=', $fromDate)
                     ->where('is_available', 1)
                     ->whereIn('project_id', $ids)
                     ->orderBy('available_date', 'ASC')
                     ->findAll();

        foreach ($rows as $r) {
            $slots = json_decode((string) ($r['time_slots'] ?? '[]'), true);
            if (!is_array($slots) || $slots === []) {
                continue;
            }
            $map[(int) $r['project_id']][$r['available_date']] = $slots;
        }

        return $map;
    }
}
