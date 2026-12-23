<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $rawCounts = $user->complaints()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [];
        foreach (Complaint::STATUSES as $status) {
            $statusCounts[$status] = (int) ($rawCounts[$status] ?? 0);
        }

        $latestComplaints = $user->complaints()
            ->with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('mahasiswa.dashboard', [
            'statusCounts' => $statusCounts,
            'totalComplaints' => array_sum($statusCounts),
            'latestComplaints' => $latestComplaints,
        ]);
    }
}
