<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard', [
            'projectCount' => Project::query()->count(),
            'unreadMessageCount' => ContactMessage::query()->whereNull('read_at')->count(),
            'recentProjects' => Project::query()->latest()->take(5)->get(['id', 'title', 'category', 'created_at']),
            'recentMessages' => ContactMessage::query()->latest()->take(5)->get(['id', 'name', 'email', 'message', 'read_at', 'created_at']),
        ]);
    }
}
