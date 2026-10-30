<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NormalizeHybridFarmingProjectText extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('projects', false)) {
            return;
        }

        // The original project was saved with presentation markup in the data
        // field. Some pages escape descriptions while others render them as
        // HTML, which made the title appear inconsistently. Store plain text
        // and let each view own its presentation.
        $this->db->query("UPDATE projects
            SET project_name = REPLACE(project_name, 'HYBRID FARMIN', 'HYBRID FARMING'),
                description = TRIM(REPLACE(REPLACE(REPLACE(description, '<h6>', ''), '</h6>', ''), 'HYBRID FARMIN', 'HYBRID FARMING'))
            WHERE project_name LIKE '%HYBRID FARMIN%'
               OR description LIKE '%HYBRID FARMIN%'
               OR description LIKE '%<h6>%'");
    }

    public function down()
    {
        // Text cleanup is intentionally irreversible; restoring malformed HTML
        // would reintroduce the rendering defect.
    }
}
