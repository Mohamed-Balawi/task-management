<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTasks = Task::count();
        $pendingTasks = Task::where('status', 'pending')->count();
        $completedTasks = Task::where('status', 'completed')->count();
        $trashedTasks = Task::onlyTrashed()->count();
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $totalCategories = Category::count();
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        $recentTasks = Task::with(['category', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $tasksByCategory = Category::withCount('tasks')
            ->orderByDesc('tasks_count')
            ->get();

        return view('cms.temp', compact(
            'totalTasks',
            'pendingTasks',
            'completedTasks',
            'trashedTasks',
            'totalUsers',
            'activeUsers',
            'totalCategories',
            'completionRate',
            'recentTasks',
            'tasksByCategory',
        ));
    }
}
