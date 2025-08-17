<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AccountRequest;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistiques générales
        $stats = [
            'total_users' => User::count(),
            'pending_requests' => AccountRequest::where('status', 'pending')->count(),
            'approved_requests' => AccountRequest::where('status', 'approved')->count(),
            'rejected_requests' => AccountRequest::where('status', 'rejected')->count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
        ];

        // Demandes en attente
        $pendingRequests = AccountRequest::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        // Utilisateurs récents
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Logs récents
        $recentLogs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingRequests', 'recentUsers', 'recentLogs'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function resetPassword(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        
        // Générer un nouveau mot de passe temporaire
        $newPassword = 'Temp' . rand(1000, 9999) . '!';
        
        $user->update([
            'password' => Hash::make($newPassword)
        ]);

        Log::info("Mot de passe réinitialisé pour l'utilisateur {$user->login} par l'admin " . Auth::user()->login);

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe réinitialisé avec succès',
            'new_password' => $newPassword
        ]);
    }

    public function toggleUserStatus($userId)
    {
        $user = User::findOrFail($userId);
        
        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'activé' : 'désactivé';
        Log::info("Statut de l'utilisateur {$user->login} changé à {$status} par l'admin " . Auth::user()->login);

        return response()->json([
            'success' => true,
            'message' => "Utilisateur {$status} avec succès",
            'is_active' => $user->is_active
        ]);
    }

    public function userLogs($userId)
    {
        $user = User::findOrFail($userId);
        $logs = ActivityLog::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.users.logs', compact('user', 'logs'));
    }

    public function profile()
    {
        $admin = Auth::user();
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::user();
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        Log::info("Profil admin mis à jour par " . $admin->login);

        return redirect()->route('admin.dashboard')->with('success', 'Profil mis à jour avec succès !');
    }
} 