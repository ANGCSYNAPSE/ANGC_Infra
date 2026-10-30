<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Brings existing installations up to the plot-map schema used by the
 * dashboard and Nova Grid panels. Every change is guarded so the migration is
 * safe for both fresh installs and databases that have already been updated.
 */
class AddProjectPlotMapSchema extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        $db = $this->db;

        if ($db->tableExists('project_plots', false)) {
            $columns = [
                'plot_kind' => "ENUM('plot','shop') NOT NULL DEFAULT 'plot' AFTER `plot_no`",
                'size_is_provisional' => "TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = size derived from the drawing, not an official schedule' AFTER `size_value`",
                'map_poly' => "TEXT NULL COMMENT 'SVG polygon points in map units' AFTER `is_corner`",
                'map_label_x' => "DECIMAL(10,2) NULL AFTER `map_poly`",
                'map_label_y' => "DECIMAL(10,2) NULL AFTER `map_label_x`",
            ];

            foreach ($columns as $name => $definition) {
                if (! $db->fieldExists($name, 'project_plots')) {
                    $db->query("ALTER TABLE `project_plots` ADD COLUMN `{$name}` {$definition}");
                }
            }
        }

        if (! $db->tableExists('project_maps', false)) {
            $this->forge->addField([
                'project_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
                'view_x' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
                'view_y' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
                'view_w' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
                'view_h' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
                'ft_per_unit' => ['type' => 'DECIMAL', 'constraint' => '10,6', 'default' => 1],
                'base_svg' => ['type' => 'LONGTEXT', 'null' => true],
                'source_note' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => false],
            ]);
            $this->forge->addKey('project_id', true);
            $this->forge->createTable('project_maps');
        }
    }

    public function down()
    {
        if ($this->db->tableExists('project_maps', false)) {
            $this->forge->dropTable('project_maps', true);
        }
        if ($this->db->tableExists('project_plots', false)) {
            foreach (['map_label_y', 'map_label_x', 'map_poly', 'size_is_provisional', 'plot_kind'] as $column) {
                if ($this->db->fieldExists($column, 'project_plots')) {
                    $this->forge->dropColumn('project_plots', $column);
                }
            }
        }
    }
}
