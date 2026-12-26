<?php

namespace App\Database\Migrations;

use App\Models\ProjectPlotModel;
use CodeIgniter\Database\Migration;

/**
 * More charges at registry: Triple PLC (a plot on a road wider than 30 ft), an East-facing charge (% of the basic
 * cost, on top of any PLC) and maintenance per sq. yd (on top of the fixed maintenance). Existing plots on a road
 * wider than 30 ft are marked Triple PLC; the plots changed are listed in writable/backups first.
 */
class AddTripleEastMaintenanceCharges extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('projects', false)) {
            return;
        }
        $cols = [
            'plc_triple_percent'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0, 'after' => 'plc_double_percent'],
            'east_facing_percent'  => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0, 'after' => 'plc_triple_percent'],
            'maintenance_per_sqyd' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0, 'after' => 'maintenance_amount'],
        ];
        foreach ($cols as $name => $def) {
            if (! $this->db->fieldExists($name, 'projects')) {
                $this->forge->addColumn('projects', [$name => $def]);
            }
        }

        if (! $this->db->tableExists('project_plots', false) || ! $this->db->fieldExists('side_front_width_ft', 'project_plots')) {
            return;
        }
        $rows = $this->db->table('project_plots')->select('id, project_id, plot_no, plc_type')
            ->whereIn('plc_type', ['none', 'single'])->where(ProjectPlotModel::WIDE_ROAD_SQL, null, false)
            ->get()->getResultArray();
        if ($rows === []) {
            return;
        }
        @mkdir(WRITEPATH . 'backups', 0775, true);
        file_put_contents(WRITEPATH . 'backups/plc_before_triple_' . date('Ymd_His') . '.json', json_encode($rows, JSON_PRETTY_PRINT));
        $this->db->table('project_plots')->whereIn('id', array_column($rows, 'id'))->update(['plc_type' => 'triple']);
    }

    public function down()
    {
        foreach (['plc_triple_percent', 'east_facing_percent', 'maintenance_per_sqyd'] as $c) {
            if ($this->db->fieldExists($c, 'projects')) {
                $this->forge->dropColumn('projects', $c);
            }
        }
    }
}
