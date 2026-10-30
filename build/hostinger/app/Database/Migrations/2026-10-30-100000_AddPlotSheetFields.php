<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Plot width / length (ft) and the remark, as on the company's plot sheet (WIDTH, LENTH, Remark New).
 */
class AddPlotSheetFields extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        $fields = [
            'width_ft'  => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true, 'after' => 'size_value'],
            'length_ft' => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true, 'after' => 'width_ft'],
            'remark'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'length_ft'],
        ];
        foreach ($fields as $name => $def) {
            if (!$this->db->fieldExists($name, 'project_plots')) {
                $this->forge->addColumn('project_plots', [$name => $def]);
            }
        }
    }

    public function down()
    {
        foreach (['remark', 'length_ft', 'width_ft'] as $name) {
            if ($this->db->fieldExists($name, 'project_plots')) {
                $this->forge->dropColumn('project_plots', $name);
            }
        }
    }
}
