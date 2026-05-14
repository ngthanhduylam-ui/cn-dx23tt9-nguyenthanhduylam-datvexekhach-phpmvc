<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Ticket;

class HistoryController extends Controller
{
    public function index(): void
    {
        $tickets = [];
        $phone = '';

        if (method_is('POST')) {
            $phone = trim($_POST['phone'] ?? '');
            if ($phone !== '') {
                $ticketModel = new Ticket();
                $tickets = $ticketModel->findByPhone($phone);
            } else {
                flash('error', 'Vui lòng nhập số điện thoại để tra cứu.');
            }
        }

        $this->view('history/index', [
            'tickets' => $tickets,
            'phone' => $phone,
        ]);
    }
}
