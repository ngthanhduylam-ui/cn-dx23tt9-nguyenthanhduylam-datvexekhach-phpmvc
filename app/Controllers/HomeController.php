<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Route;
use App\Models\BusType;
use App\Models\Trip;

class HomeController extends Controller
{
    public function index(): void
    {
        clear_old();
        $routeModel = new Route();
        $busTypeModel = new BusType();
        $tripModel = new Trip();

        $origin = $_GET['origin'] ?? '';
        $destination = $_GET['destination'] ?? '';
        $date = $_GET['date'] ?? date('Y-m-d');
        $busTypeId = isset($_GET['bus_type_id']) && $_GET['bus_type_id'] !== '' ? (int) $_GET['bus_type_id'] : null;

        $results = [];
        if (isset($_GET['search'])) {
            $results = $tripModel->searchSchedules($date, $origin ?: null, $destination ?: null, $busTypeId);
        }

        $this->view('home/index', [
            'origins' => $routeModel->allOrigins(),
            'destinations' => $routeModel->allDestinations(),
            'busTypes' => $busTypeModel->all(),
            'results' => $results,
            'filters' => [
                'origin' => $origin,
                'destination' => $destination,
                'date' => $date,
                'bus_type_id' => $busTypeId,
            ],
        ]);
    }
}
