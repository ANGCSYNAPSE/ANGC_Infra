<?php // app/Controllers/ActivityLogController.php (NO CHANGES)

namespace App\Controllers;

use App\Models\ActivityLogModel;

class ActivityLogController extends BaseController
{
    protected $activityLogModel;

    public function __construct()
    {
        $this->activityLogModel = new ActivityLogModel();
    }

    /**
     * Displays the list of all activity logs.
     * Accessible only by users with 'activity_logs:view' permission.
     */
    public function index()
    {
        $data = [
            'title' => 'System Activity Logs',
            'logs' => $this->activityLogModel->getLogsWithUserEmail(),
        ];
        return view('activity_logs/index', $data);
    }
}