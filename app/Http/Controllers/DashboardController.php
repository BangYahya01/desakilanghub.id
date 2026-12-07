<?php

namespace App\Http\Controllers;

use App\Models\complaint;
use App\Models\Resident;
use App\Models\User;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika admin
        if ($user->role_id == 1) {
            return $this->adminDashboard();
        }

        // Jika user biasa (warga)
        return $this->userDashboard();
    }

    private function adminDashboard()
    {
        // Statistik untuk Admin
        $profile = VillageProfile::current();
        $officials = VillageOfficial::ordered()->get();
        $totalResidents = $profile?->population_count
            ? (int) $profile->population_count
            : Resident::count();
        $totalComplaints = complaint::count();
        $newComplaints = complaint::where('status', 'new')->count();
        $processingComplaints = complaint::where('status', 'processing')->count();
        $completedComplaints = complaint::where('status', 'completed')->count();
        $totalUsers = User::where('role_id', 2)->count();
        $pendingUsers = User::where('status', 'submitted')->count();
        $activeUsers = User::where('status', 'approved')->where('role_id', 2)->count();

        // Aduan terbaru (5 terakhir)
        $recentComplaints = complaint::with('resident')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Penduduk terbaru + demografi (untuk table & analisis demografi)
        $recentResidents = Resident::orderBy('created_at', 'desc')->limit(6)->get();
        $genderMale = Resident::where('gender', 'male')->count();
        $genderFemale = Resident::where('gender', 'female')->count();

        $ageGroups = ['0-14' => 0, '15-24' => 0, '25-44' => 0, '45-64' => 0, '65+' => 0];
        foreach (Resident::pluck('birth_date') as $birthDate) {
            if (! $birthDate) {
                continue;
            }
            $age = \Carbon\Carbon::parse($birthDate)->age;
            if ($age <= 14) {
                $ageGroups['0-14']++;
            } elseif ($age <= 24) {
                $ageGroups['15-24']++;
            } elseif ($age <= 44) {
                $ageGroups['25-44']++;
            } elseif ($age <= 64) {
                $ageGroups['45-64']++;
            } else {
                $ageGroups['65+']++;
            }
        }

        return view('pages.dashboard', compact(
            'totalResidents',
            'totalComplaints',
            'newComplaints',
            'processingComplaints',
            'completedComplaints',
            'totalUsers',
            'pendingUsers',
            'activeUsers',
            'recentComplaints',
            'recentResidents',
            'genderMale',
            'genderFemale',
            'ageGroups',
            'profile',
            'officials'
        ));
    }

    private function userDashboard()
    {
        $user = Auth::user();
        $resident = Resident::where('name', $user->name)->first();

        if (! $resident) {
            $totalComplaints = 0;
            $newComplaints = 0;
            $processingComplaints = 0;
            $completedComplaints = 0;
            $recentComplaints = collect();
        } else {
            // Statistik aduan user
            $totalComplaints = complaint::where('resident_id', $resident->id)->count();
            $newComplaints = complaint::where('resident_id', $resident->id)->where('status', 'new')->count();
            $processingComplaints = complaint::where('resident_id', $resident->id)->where('status', 'processing')->count();
            $completedComplaints = complaint::where('resident_id', $resident->id)->where('status', 'completed')->count();

            // Aduan terbaru user (5 terakhir)
            $recentComplaints = complaint::where('resident_id', $resident->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        }

        return view('pages.dashboard', compact(
            'totalComplaints',
            'newComplaints',
            'processingComplaints',
            'completedComplaints',
            'recentComplaints',
            'resident'
        ));
    }
}
