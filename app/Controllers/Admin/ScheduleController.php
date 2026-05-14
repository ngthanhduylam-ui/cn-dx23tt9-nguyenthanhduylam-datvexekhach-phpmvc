<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Schedule;
use App\Models\Trip;

class ScheduleController extends Controller
{
    public function index(): void
    {
        $this->adminAuth();
        $model = new Schedule();
        $this->view('admin/schedules/index', ['schedules' => $model->all()], 'layouts/admin');
    }

    public function create(): void
    {
        $this->adminAuth();
        $scheduleModel = new Schedule();
        $tripModel = new Trip();

        if (method_is('POST')) {
            $data = [
                'trip_id' => (int) ($_POST['trip_id'] ?? 0),
                'departure_time' => trim($_POST['departure_time'] ?? ''),
                'arrival_time' => trim($_POST['arrival_time'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];

            if (!$data['trip_id'] || !$data['departure_time'] || !$data['arrival_time']) {
                flash('error', 'Vui lòng nhập đầy đủ thông tin lịch trình.');
            } else {
                $scheduleModel->create($data);
                flash('success', 'Thêm lịch trình thành công.');
                redirect('admin/schedules');
            }
        }

        $this->view('admin/schedules/form', [
            'schedule' => null,
            'trips' => $tripModel->all(),
            'action' => 'create',
        ], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        $this->adminAuth();
        $scheduleModel = new Schedule();
        $tripModel = new Trip();

        $schedule = $scheduleModel->find((int) $id);
        if (!$schedule) {
            flash('error', 'Không tìm thấy lịch trình.');
            redirect('admin/schedules');
        }

        if (method_is('POST')) {
            $data = [
                'trip_id' => (int) ($_POST['trip_id'] ?? 0),
                'departure_time' => trim($_POST['departure_time'] ?? ''),
                'arrival_time' => trim($_POST['arrival_time'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];

            if (!$data['trip_id'] || !$data['departure_time'] || !$data['arrival_time']) {
                flash('error', 'Vui lòng nhập đầy đủ thông tin lịch trình.');
            } else {
                $scheduleModel->update((int) $id, $data);
                flash('success', 'Cập nhật lịch trình thành công.');
                redirect('admin/schedules');
            }
        }

        $this->view('admin/schedules/form', [
            'schedule' => $schedule,
            'trips' => $tripModel->all(),
            'action' => 'edit',
        ], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        $this->adminAuth();
        $model = new Schedule();
        $model->delete((int) $id);
        flash('success', 'Xóa lịch trình thành công.');
        redirect('admin/schedules');
    }
}
