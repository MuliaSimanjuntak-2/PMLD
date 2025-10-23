<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PentestRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Admin dashboard with statistics
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_requests' => PentestRequest::count(),
            'pending_requests' => PentestRequest::where('status', 'pending')->count(),
            'running_requests' => PentestRequest::where('status', 'running')->count(),
            'completed_requests' => PentestRequest::where('status', 'completed')->count(),
        ];

        // Recent activities
        $recent_users = User::latest()->take(5)->get();
        $recent_requests = PentestRequest::with('creator')->latest()->take(10)->get();

        // Status distribution for chart
        $status_distribution = PentestRequest::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin2.dashboard', compact('stats', 'recent_users', 'recent_requests', 'status_distribution'));
    }

    /**
     * Manage users
     */
    public function users()
    {
        $users = User::withCount('pentestRequests')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    /**
     * Manage pentest requests
     */
    public function pentest()
    {
        $requests = PentestRequest::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.pentest', compact('requests'));
    }

    /**
     * Toggle user active status
     */
    public function toggleUserStatus(User $user)
    {
        // Prevent admin from deactivating themselves
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User {$user->name} has been {$status}.");
    }

    /**
     * Change user role
     */
    public function changeUserRole(User $user, Request $request)
    {
        $request->validate([
            'role' => 'required|in:admin,user'
        ]);

        // Prevent admin from changing their own role
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $request->role]);

        return back()->with('success', "User {$user->name} role changed from {$oldRole} to {$request->role}.");
    }
}
