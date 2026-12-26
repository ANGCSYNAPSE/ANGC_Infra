<?php

namespace App\Database\Migrations;

use App\Models\ProjectPlotModel;
use CodeIgniter\Database\Migration;

/**
 * Single PLC = a plot with roads on two (or more) sides: mark the existing plots (only those with no PLC yet;
 * Double PLC, a park-facing plot, stays the admin's choice). The plots changed are listed in writable/backups first.
 * From now on ProjectPlotModel::derivePlc() keeps this up to date after every save / import.
 */
class DeriveSinglePlcFromRoads extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('project_plots', false) || ! $this->db->fieldExists('side_front_type', 'project_plots')) {
            return;
        }
        $rows = $this->db->table('project_plots')->select('id, project_id, plot_no, plc_type')
            ->where('plc_type', 'none')->where(ProjectPlotModel::ROAD_SIDES_SQL . ' >= 2', null, false)
            ->get()->getResultArray();
        if ($rows === []) {
            return;
        }
        @mkdir(WRITEPATH . 'backups', 0775, true);
        file_put_contents(WRITEPATH . 'backups/plc_before_single_' . date('Ymd_His') . '.json', json_encode($rows, JSON_PRETTY_PRINT));
        $this->db->table('project_plots')->whereIn('id', array_column($rows, 'id'))->update(['plc_type' => 'single']);
    }

    public function down()
    {
        // The plots changed are listed in writable/backups (their plc_type was 'none').
    }
}
