<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Route;
use App\Models\Trip;
use App\Models\Schedule;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->adminAuth();

        $routeModel = new Route();
        $tripModel = new Trip();
        $scheduleModel = new Schedule();
        $ticketModel = new Ticket();
        $revenue = $ticketModel->revenueSummary();

        $this->view('admin/dashboard/index', [
            'routeCount' => count($routeModel->all()),
            'tripCount' => count($tripModel->all()),
            'scheduleCount' => count($scheduleModel->all()),
            'ticketCount' => count($ticketModel->allWithDetails()),
            'revenue' => $revenue,
        ], 'layouts/admin');
    }
}
