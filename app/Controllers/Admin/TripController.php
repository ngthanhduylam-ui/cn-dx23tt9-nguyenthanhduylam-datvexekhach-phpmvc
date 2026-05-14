<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Trip;
use App\Models\Route;
use App\Models\BusType;

class TripController extends Controller
{
    public function index(): void
    {
        $this->adminAuth();
        $model = new Trip();
        $this->view('admin/trips/index', ['trips' => $model->all()], 'layouts/admin');
    }

    public function create(): void
    {
        $this->adminAuth();
        $tripModel = new Trip();
        $routeModel = new Route();
        $busTypeModel = new BusType();

        if (method_is('POST')) {
            $data = [
                'route_id' => (int) ($_POST['route_id'] ?? 0),
                'bus_type_id' => (int) ($_POST['bus_type_id'] ?? 0),
                'trip_code' => trim($_POST['trip_code'] ?? ''),
                'note' => trim($_POST['note'] ?? ''),
            ];

            if (!$data['route_id'] || !$data['bus_type_id'] || !$data['trip_code']) {
                flash('error', 'Vui lòng nhập đủ thông tin chuyến xe.');
            } else {
                $tripModel->create($data);
                flash('success', 'Thêm chuyến xe thành công.');
                redirect('admin/trips');
            }
        }

        $this->view('admin/trips/form', [
            'trip' => null,
            'routes' => $routeModel->all(),
            'busTypes' => $busTypeModel->all(),
            'action' => 'create',
        ], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        $this->adminAuth();
        $tripModel = new Trip();
        $routeModel = new Route();
        $busTypeModel = new BusType();

        $trip = $tripModel->find((int) $id);
        if (!$trip) {
            flash('error', 'Không tìm thấy chuyến xe.');
            redirect('admin/trips');
        }

        if (method_is('POST')) {
            $data = [
                'route_id' => (int) ($_POST['route_id'] ?? 0),
                'bus_type_id' => (int) ($_POST['bus_type_id'] ?? 0),
                'trip_code' => trim($_POST['trip_code'] ?? ''),
                'note' => trim($_POST['note'] ?? ''),
            ];

            if (!$data['route_id'] || !$data['bus_type_id'] || !$data['trip_code']) {
                flash('error', 'Vui lòng nhập đủ thông tin chuyến xe.');
            } else {
                $tripModel->update((int) $id, $data);
                flash('success', 'Cập nhật chuyến xe thành công.');
                redirect('admin/trips');
            }
        }

        $this->view('admin/trips/form', [
            'trip' => $trip,
            'routes' => $routeModel->all(),
            'busTypes' => $busTypeModel->all(),
            'action' => 'edit',
        ], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        $this->adminAuth();
        $model = new Trip();
        $model->delete((int) $id);
        flash('success', 'Xóa chuyến xe thành công.');
        redirect('admin/trips');
    }
}
