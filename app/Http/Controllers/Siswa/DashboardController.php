<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $aspirations = $request->user()
            ->aspirations()
            ->with('category')
            ->latest()
            ->paginate(9);

        $totalCount = $request->user()->aspirations()->count();
        $pendingCount = $request->user()->aspirations()->where('status', 'pending')->count();
        $processingCount = $request->user()->aspirations()->where('status', 'processing')->count();
        $completedCount = $request->user()->aspirations()->where('status', 'completed')->count();

        return view('siswa.dashboard', compact(
            'aspirations',
            'totalCount',
            'pendingCount',
            'processingCount',
            'completedCount'
        ));
    }
}
