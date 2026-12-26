<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use App\Models\RankModel;
use App\Models\ProjectRankValueModel;
use CodeIgniter\Controller;

class ProjectRankController extends Controller
{
    /**
     * Show the form to create a new project rank value.
     */
    public function create()
    {
        // Assume you have ProjectModel and RankModel to fetch data
        // If not, you'll need to create them similarly to the RankModel.
        $projectModel = new ProjectModel();
        $rankModel = new RankModel();

        // Fetch all projects and ranks to populate the dropdowns
        $data['projects'] = $projectModel->findAll();
        $data['ranks'] = $rankModel->findAll();

        return view('projects/project_rank_form', $data);
    }

    /**
     * Save a new project rank value to the database.
     */
    public function store()
    {
        if (!$this->validate(['project_id' => 'required|is_natural_no_zero', 'rank_id' => 'required|is_natural_no_zero', 'value' => 'required|numeric'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $projectRankModel = new ProjectRankValueModel();
        
        // Get data from the form
        $data = [
            'project_id' => $this->request->getPost('project_id'),
            'rank_id'    => $this->request->getPost('rank_id'),
            'rank_value' => $this->request->getPost('value'),
        ];
        
        // Insert the data into the project_rank_values table
        $projectRankModel->insert($data);

        return redirect()->to(base_url('projectranks/create'))->with('success', 'Project rank value saved successfully.');
    }
}