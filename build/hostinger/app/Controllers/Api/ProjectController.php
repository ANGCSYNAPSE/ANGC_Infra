<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProjectModel;
use App\Services\ProjectPricingService;

class ProjectController extends BaseController
{
    /**
     * Public API endpoint allowing external integrations to query real-time matrix pricing metrics.
     * URI Target: /api/v1/projects/pricing/(:num)
     */
    public function getPricing($id = null)
    {
        if (empty($id)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Project target identifier parameter is required.'
            ])->setStatusCode(400);
        }

        $projectModel = new ProjectModel();
        $project      = $projectModel->find($id);

        if (!$project) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Requested project tracking definition was not found.'
            ])->setStatusCode(404);
        }

        // Initialize our Service Container
        $pricingService = new ProjectPricingService();
        $calculatedData = $pricingService->calculate($project);

        // Sanitize outbound profile array to protect underlying system properties
        $outputPayload = [
            'project_id'                 => (int)$calculatedData['id'],
            'project_name'               => $calculatedData['name'] ?? '',
            'current_unit_price'         => $calculatedData['current_value'],
            'current_unit_price_raw'     => $calculatedData['current_value_raw'],
            'inventory_status'           => $calculatedData['current_status'],
            'units_left_total'           => $calculatedData['units_left_total'],
            'units_left_at_current_rate' => $calculatedData['units_left_at_current_step'],
            'khasra_no'                  => $calculatedData['khasra_no'],
            'active_tier_label'          => $calculatedData['current_tier_label'],
            'is_price_promoted'          => $calculatedData['price_promoted'],
            'next_tier_projected_price'  => $calculatedData['next_tier_price'],
        ];

        return $this->response->setJSON([
            'status'    => 'success',
            'timestamp' => time(),
            'data'      => $outputPayload
        ]);
    }
}