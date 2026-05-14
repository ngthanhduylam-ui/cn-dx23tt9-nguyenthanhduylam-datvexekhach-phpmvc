<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index(): void
    {
        $this->adminAuth();
        $ticketModel = new Ticket();
        $this->view('admin/tickets/index', [
            'tickets' => $ticketModel->allWithDetails(),
            'ticketStatuses' => config('ticket_statuses', []),
            'paymentStatuses' => config('payment_statuses', []),
        ], 'layouts/admin');
    }

    public function updateStatus(string $id): void
    {
        $this->adminAuth();
        $status = $_POST['status'] ?? 'pending';
        if (!in_array($status, config('ticket_statuses', []), true)) {
            flash('error', 'Trạng thái vé không hợp lệ.');
            redirect('admin/tickets');
        }

        $ticketModel = new Ticket();
        $ticketModel->updateStatus((int) $id, $status);
        flash('success', 'Cập nhật trạng thái vé thành công.');
        redirect('admin/tickets');
    }

    public function updatePayment(string $id): void
    {
        $this->adminAuth();
        $status = $_POST['payment_status'] ?? 'unpaid';
        if (!in_array($status, config('payment_statuses', []), true)) {
            flash('error', 'Trạng thái thanh toán không hợp lệ.');
            redirect('admin/tickets');
        }

        $ticketModel = new Ticket();
        $ticketModel->updatePaymentStatus((int) $id, $status);
        flash('success', 'Cập nhật trạng thái thanh toán thành công.');
        redirect('admin/tickets');
    }
}
