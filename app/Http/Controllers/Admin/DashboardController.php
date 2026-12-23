<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $rawCounts = Complaint::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [];
        foreach (Complaint::STATUSES as $status) {
            $statusCounts[$status] = (int) ($rawCounts[$status] ?? 0);
        }

        return view('admin.dashboard', [
            'statusCounts' => $statusCounts,
            'totalComplaints' => array_sum($statusCounts),
        ]);
    }
}
