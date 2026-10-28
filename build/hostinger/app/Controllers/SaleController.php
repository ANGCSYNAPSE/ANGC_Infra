<?php

namespace App\Controllers;

use App\Models\PropertyModel;
use App\Models\SaleModel;

class SaleController extends BaseController
{
    protected $saleModel;
    protected $propertyModel;

    public function __construct()
    {
        $this->saleModel = new SaleModel();
        $this->propertyModel = new PropertyModel();
    }

    public function index()
    {
        $sales = $this->saleModel->findAll();
        
        $data = [
            'title' => 'Manage Sales',
            'sales' => $sales
        ];

        return view('templates/header', $data)
             . view('sales/index', $data)
             . view('templates/footer');
    }

    public function create()
    {
        // Get only available properties for the sale form
        $properties = $this->propertyModel->where('status', 'available')->findAll();
        
        $data = [
            'title' => 'Create New Sale',
            'properties' => $properties,
        ];

        return view('templates/header', $data)
             . view('sales/form', $data)
             . view('templates/footer');
    }

    public function store()
    {
        $rules = [
            'property_id' => 'required|is_natural_no_zero',
            'customer_name' => 'required',
            'total_sale_price' => 'required|numeric',
            'sale_date' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Save the sale
        $this->saleModel->save($this->request->getPost());

        // Update the property status to 'sold'
        $propertyId = $this->request->getPost('property_id');
        $this->propertyModel->update($propertyId, ['status' => 'sold']);

        return redirect()->to('/sales')->with('success', 'Sale created successfully.');
    }

    public function delete($id = null)
    {
        $sale = $this->saleModel->find($id);

        if ($sale) {
            // Revert the property status back to 'available'
            $this->propertyModel->update($sale['property_id'], ['status' => 'available']);
            $this->saleModel->delete($id);
            return redirect()->to('/sales')->with('success', 'Sale deleted successfully.');
        }

        return redirect()->to('/sales')->with('error', 'Sale not found.');
    }
}