<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertyModel extends Model
{
    protected $table = 'properties';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'location', 'area_per_unit', 'unit_base_price', 'status'];
    protected $useTimestamps = true;

    // Method to get the dynamically calculated final price of a property
    public function getFinalPrice($propertyId)
    {
        // Load other models
        $saleModel = new SaleModel();
        $priceTierModel = new PriceTierModel();

        // Get the total number of sales
        $totalSales = $saleModel->countAllResults();

        // Find the appropriate price tier based on total sales
        $priceTier = $priceTierModel
            ->where('sales_threshold <=', $totalSales)
            ->orderBy('sales_threshold', 'DESC')
            ->first();

        // Get the base property data
        $property = $this->find($propertyId);
        if (!$property) {
            return null; // or throw an exception
        }

        // Calculate the current price per sq ft
        $currentPricePerSqFt = (float)$property['unit_base_price'];
        if ($priceTier) {
            $increasePercentage = (float)$priceTier['price_increase_percentage'];
            $currentPricePerSqFt += $currentPricePerSqFt * ($increasePercentage / 100);
        }

        // Calculate the final price
        return $currentPricePerSqFt * (float)$property['area_per_unit'];
    }
}