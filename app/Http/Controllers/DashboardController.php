<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Suggestion;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'title' => 'Dashboard Admin',
            'total_complaints' => Complaint::count(),
            'processed_complaints' => Complaint::where('status', 'Diproses')->count(),
            'completed_complaints' => Complaint::where('status', 'Selesai')->count(),

            'total_suggestions' => Suggestion::count(),
            'urgent' => Suggestion::where('kepentingan', 'Tinggi')->count(),
            'medium' => Suggestion::where('kepentingan', 'Sedang')->count(),
            'latest_complaints' => Complaint::latest()->take(3)->get(),
            'latest_suggestions' => Suggestion::latest()->take(3)->get(),
        ]);
    }
}
