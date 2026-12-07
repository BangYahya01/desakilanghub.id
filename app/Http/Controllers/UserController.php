<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ======================
    //   ACCOUNT REQUEST PAGE
    // ======================
    public function account_request_view()
    {
        $users = User::where('status', 'submitted')->get();
        $residents = Resident::all(); // FIX: tidak pakai user_id

        return view('pages.account-request.index', [
            'users' => $users,
            'residents' => $residents,
        ]);
    }

    // ======================
    //   LIST ACCOUNT PAGE
    // ======================
    public function account_list_view(Request $request)
    {
        $q = trim($request->input('q', ''));
        $status = $request->input('status', '');

        $users = User::where('role_id', 2)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%');
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('name')
            ->get();

        return view('pages.account-list.index', [
            'users' => $users,
        ]);
    }

    // ======================
    //   PROFILE VIEW
    // ======================
    public function profile_view()
    {
        return view('pages.profile.index');
    }

    // ======================
    //   UPDATE PROFILE
    // ======================
    public function update_profile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
        ]);

        $request->user()->update([
            'name' => $validated['name'],
        ]);

        return back()->with('success', 'Berhasil Mengubah Profil');
    }

    public function change_password_view()
    {
        return view('pages.profile.change-password');
    }

    public function change_password(Request $request)
    {
        $request->validate([
            'old_password' => 'required|min:8',
            'new_password' => 'required|min:8',
        ]);

        $user = $request->user();

        // Cek password lama
        $oldPasswordValid = Hash::check($request->old_password, $user->password);

        if (! $oldPasswordValid) {
            return back()->with('error', 'Gagal mengubah password, password lama tidak valid');
        }

        // Simpan password baru dalam HASH
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Berhasil Mengubah Password');
    }

}
