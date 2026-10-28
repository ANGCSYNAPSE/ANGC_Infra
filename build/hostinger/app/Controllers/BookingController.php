<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\I18n\Time;

class BookingController extends BaseController
{
    /**
     * Renders a calendar view with available booking dates.
     */
    public function index()
    {
        // For this example, we'll hardcode some available dates.
        // In a real-world application, these dates would likely be
        // fetched from a database model.
        // The dates are in YYYY-MM-DD format.
        $availableDates = [
            '2025-09-10',
            '2025-09-12',
            '2025-09-15',
            '2025-09-16',
            '2025-09-18',
            '2025-09-22',
            '2025-10-02',
            '2025-10-05',
        ];
        
        // Pass the dates to the view.
        $data = [
            'availableDates' => array_flip($availableDates), // Flip for faster lookup
            'currentMonth' => date('Y-m'), // We'll display the current month
        ];

        return view('booking_calendar', $data);
    }
}
