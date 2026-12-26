<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

/** Add one sample project: php spark db:seed DummyProjectSeeder */
class DummyProjectSeeder extends Seeder
{
    public function run()
    {
        $name = 'Demo Green Valley (Dummy)';
        $existing = $this->db->table('projects')->where('project_name', $name)->get()->getRowArray();
        if ($existing) {
            echo 'Dummy project already exists (ID ' . $existing['id'] . ').' . PHP_EOL;
            return;
        }

        $this->db->transException(true)->transStart();
        $this->db->table('projects')->insert([
            'project_name' => $name,
            'project_type' => 'unit',
            'project_size_unit' => 'Sq. Meters',
            'project_size' => 10000,
            'total_units' => 10000,
            'units_sold' => 0,
            'resale_units' => 0,
            'unit_base_price' => 1000,
            'min_withdrawal_value' => 500,
            'project_base_percent' => 0,
            'price_increase_unit' => 'amount',
            'price_increase_value' => 0,
            'price_increase_threshold' => 500,
            'is_processing_payment' => 0,
            'project_address' => 'Demo Site, Sample Road',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'pin_code' => '302001',
            'country' => 'IN',
            'description' => '<h6>Demo Green Valley</h6><p>Fictional project for demonstration and testing. 10,000 square meters at INR 1,000 per unit. All details are dummy data.</p>',
            'location' => '',
            'map' => '',
            'project_images' => '[]',
            'status' => 'disabled',
            'status_locked' => 1,
            'status_note' => 'Dummy data for demonstration and testing only.',
            'status_changed_at' => date('Y-m-d H:i:s'),
        ]);
        $projectId = (int) $this->db->insertID();

        $this->db->table('project_khasra_details')->insert([
            'project_id' => $projectId,
            'khasra_no' => 'DEMO-001',
            'total_units' => 10000,
            'units_sold' => 0,
        ]);
        $this->db->table('project_pricing_tiers')->insert([
            'project_id' => $projectId,
            'tier_name' => 'Demo flat pricing',
            'start_unit' => 1,
            'end_unit' => 10000,
            'increase_value' => 0,
            'increase_type' => 'amount',
            'increase_step' => 500,
        ]);

        // Match project creation in the admin: inherit the first project's ranks.
        $canonical = $this->db->table('projects')->orderBy('id', 'ASC')->get(1)->getRowArray();
        if ($canonical && (int) $canonical['id'] !== $projectId) {
            $ranks = $this->db->table('ranks')->where('project_id', $canonical['id'])->get()->getResultArray();
            foreach ($ranks as $rank) {
                unset($rank['rank_id']);
                $rank['project_id'] = $projectId;
                $this->db->table('ranks')->insert($rank);
            }
        }

        $this->db->transComplete();
        if (!$this->db->transStatus()) {
            throw new RuntimeException('Could not create the dummy project.');
        }
        echo 'Created dummy project (ID ' . $projectId . ').' . PHP_EOL;
    }
}
