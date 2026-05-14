<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', __DIR__);

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/app/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

require BASE_PATH . '/app/Core/helpers.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\BookingController;
use App\Controllers\HistoryController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\RouteController;
use App\Controllers\Admin\TripController;
use App\Controllers\Admin\ScheduleController;
use App\Controllers\Admin\TicketController;

$router = new Router();

// User routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/search', [HomeController::class, 'index']);
$router->get('/booking/{id}/seats', [BookingController::class, 'seats']);
$router->match(['GET', 'POST'], '/booking/review', [BookingController::class, 'review']);
$router->post('/booking/confirm', [BookingController::class, 'confirm']);
$router->get('/booking/success/{code}', [BookingController::class, 'success']);
$router->match(['GET', 'POST'], '/history', [HistoryController::class, 'index']);

// Admin auth
$router->match(['GET', 'POST'], '/admin/login', [AuthController::class, 'login']);
$router->post('/admin/logout', [AuthController::class, 'logout']);

// Admin dashboard
$router->get('/admin', [DashboardController::class, 'index']);

// Admin routes CRUD
$router->get('/admin/routes', [RouteController::class, 'index']);
$router->match(['GET', 'POST'], '/admin/routes/create', [RouteController::class, 'create']);
$router->match(['GET', 'POST'], '/admin/routes/edit/{id}', [RouteController::class, 'edit']);
$router->post('/admin/routes/delete/{id}', [RouteController::class, 'delete']);

// Admin trips CRUD
$router->get('/admin/trips', [TripController::class, 'index']);
$router->match(['GET', 'POST'], '/admin/trips/create', [TripController::class, 'create']);
$router->match(['GET', 'POST'], '/admin/trips/edit/{id}', [TripController::class, 'edit']);
$router->post('/admin/trips/delete/{id}', [TripController::class, 'delete']);

// Admin schedules CRUD
$router->get('/admin/schedules', [ScheduleController::class, 'index']);
$router->match(['GET', 'POST'], '/admin/schedules/create', [ScheduleController::class, 'create']);
$router->match(['GET', 'POST'], '/admin/schedules/edit/{id}', [ScheduleController::class, 'edit']);
$router->post('/admin/schedules/delete/{id}', [ScheduleController::class, 'delete']);

// Admin tickets
$router->get('/admin/tickets', [TicketController::class, 'index']);
$router->post('/admin/tickets/update-status/{id}', [TicketController::class, 'updateStatus']);
$router->post('/admin/tickets/update-payment/{id}', [TicketController::class, 'updatePayment']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
