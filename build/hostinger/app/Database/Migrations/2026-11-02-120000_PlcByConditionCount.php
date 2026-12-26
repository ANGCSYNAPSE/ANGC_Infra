<?php

namespace App\Database\Migrations;

use App\Models\ProjectPlotModel;
use CodeIgniter\Database\Migration;

/**
 * PLC by how many conditions a plot meets (corner, park facing, road wider than 30 ft, east facing): 1 = Single,
 * 2 = Double, 3+ = Triple. Re-derives every plot with sides / facing on record; the plots whose PLC changes are
 * listed (with their old PLC) in writable/backups first. East facing is now one of the conditions, not its own charge.
 */
class PlcByConditionCount extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('project_plots', false) || ! $this->db->fieldExists('side_front_type', 'project_plots')) {
            return;
        }
        $want = "CASE " . ProjectPlotModel::PLC_POINTS_SQL . " WHEN 0 THEN 'none' WHEN 1 THEN 'single' WHEN 2 THEN 'double' ELSE 'triple' END";
        $rows = $this->db->table('project_plots')->select("id, project_id, plot_no, plc_type, {$want} AS new_plc", false)
            ->where(ProjectPlotModel::PLC_KNOWN_SQL, null, false)->having('new_plc <> plc_type', null, false)
            ->get()->getResultArray();
        if ($rows === []) {
            return;
        }
        @mkdir(WRITEPATH . 'backups', 0775, true);
        file_put_contents(WRITEPATH . 'backups/plc_before_condition_count_' . date('Ymd_His') . '.json', json_encode($rows, JSON_PRETTY_PRINT));
        (new ProjectPlotModel())->derivePlc();
    }

    public function down()
    {
        // The plots changed and their old PLC are listed in writable/backups.
    }
}
