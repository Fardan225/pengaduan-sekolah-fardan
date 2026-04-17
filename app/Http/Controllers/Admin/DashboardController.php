<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspiration::with(['user', 'category'])->latest();

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by student name
        if ($request->filled('student')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->student . '%');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter by year
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $aspirations = $query->paginate(10);
        $categories = Category::all();

        // Stats
        $totalAspirations = Aspiration::count();
        $pendingCount = Aspiration::where('status', 'pending')->count();
        $processingCount = Aspiration::where('status', 'processing')->count();
        $completedCount = Aspiration::where('status', 'completed')->count();

        return view('admin.dashboard', compact(
            'aspirations',
            'categories',
            'totalAspirations',
            'pendingCount',
            'processingCount',
            'completedCount'
        ));
    }
}
