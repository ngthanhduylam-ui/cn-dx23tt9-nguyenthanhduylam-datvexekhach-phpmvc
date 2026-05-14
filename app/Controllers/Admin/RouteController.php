<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Route;

class RouteController extends Controller
{
    public function index(): void
    {
        $this->adminAuth();
        $model = new Route();
        $this->view('admin/routes/index', ['routes' => $model->all()], 'layouts/admin');
    }

    public function create(): void
    {
        $this->adminAuth();
        $model = new Route();

        if (method_is('POST')) {
            $data = [
                'origin' => trim($_POST['origin'] ?? ''),
                'destination' => trim($_POST['destination'] ?? ''),
                'distance_km' => (float) ($_POST['distance_km'] ?? 0),
                'base_price' => (float) ($_POST['base_price'] ?? 0),
            ];

            if (!$data['origin'] || !$data['destination'] || $data['base_price'] <= 0) {
                flash('error', 'Vui lòng nhập đủ thông tin tuyến xe.');
            } else {
                $model->create($data);
                flash('success', 'Thêm tuyến xe thành công.');
                redirect('admin/routes');
            }
        }

        $this->view('admin/routes/form', ['route' => null, 'action' => 'create'], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        $this->adminAuth();
        $model = new Route();
        $route = $model->find((int) $id);

        if (!$route) {
            flash('error', 'Không tìm thấy tuyến xe.');
            redirect('admin/routes');
        }

        if (method_is('POST')) {
            $data = [
                'origin' => trim($_POST['origin'] ?? ''),
                'destination' => trim($_POST['destination'] ?? ''),
                'distance_km' => (float) ($_POST['distance_km'] ?? 0),
                'base_price' => (float) ($_POST['base_price'] ?? 0),
            ];

            if (!$data['origin'] || !$data['destination'] || $data['base_price'] <= 0) {
                flash('error', 'Vui lòng nhập đủ thông tin tuyến xe.');
            } else {
                $model->update((int) $id, $data);
                flash('success', 'Cập nhật tuyến xe thành công.');
                redirect('admin/routes');
            }
        }

        $this->view('admin/routes/form', ['route' => $route, 'action' => 'edit'], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        $this->adminAuth();
        $model = new Route();
        $model->delete((int) $id);
        flash('success', 'Xóa tuyến xe thành công.');
        redirect('admin/routes');
    }
}
