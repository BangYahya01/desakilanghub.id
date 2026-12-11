<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Beranda publik
    public function beranda()
    {
        $news = \App\Models\News::where('published', true)->orderBy('created_at', 'desc')->take(5)->get();

        return view('pages.home', [
            'news' => $news,
            'profile' => \App\Support\VillageData::profile(),
            'stats' => \App\Support\VillageData::stats(),
            'home' => \App\Models\HomepageSetting::currentOrDefault(),
            'stops' => \App\Models\HomepageStop::publicStops(),
        ]);
    }

    // Halaman form login (terpisah dari landing page)
    public function loginView()
    {
        // Jika user sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('pages.auth.login-form');
    }

    // Proses login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $userStatus = Auth::user()->status;

            if ($userStatus === 'submitted') {
                $this->_logout($request);

                return back()->withErrors([
                    'email' => 'Akun anda masih menunggu persetujuan admin',
                ])->onlyInput('email');
            } elseif ($userStatus === 'rejected') {
                $this->_logout($request);

                return back()->withErrors([
                    'email' => 'Akun anda telah ditolak admin',
                ])->onlyInput('email');
            }

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Terjadi Kesalahan, periksa kembali Email atau password anda',
        ])->onlyInput('email');
    }

    // Halaman register
    public function registerView()
    {
        // Jika user sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('pages.auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        // Jika user sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role_id = 2; // user penduduk
        $user->status = 'submitted'; // menunggu persetujuan admin
        $user->saveOrFail();

        return redirect('/')->with('success', 'Berhasil Mendaftarkan Akun, Menunggu Persetujuan Admin');
    }

    public function _logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    // Logout
    public function logout(Request $request)
    {
        // Jika user belum login, redirect ke login
        if (! Auth::check()) {
            return redirect('/login');
        }

        $this->_logout($request);

        return redirect('/login');
    }

    // permintaan akun

    // Setujui akun saja (tanpa menambahkan sebagai penduduk)
    /**
     * @param  int  $id
     */
    public function approveSimple($id)
    {
        $user = User::findOrFail($id);

        if (! in_array($user->status, ['submitted', 'rejected'])) {
            return back()->with('error', 'Akun ini tidak dapat diaktifkan.');
        }

        $user->status = 'approved';
        $user->save();

        return back()->with('success', 'Akun berhasil diaktifkan!');
    }

    // Halaman form untuk approve dengan data penduduk
    /**
     * @param  int  $id
     */
    public function approveView($id)
    {
        $user = User::findOrFail($id);

        // Cek apakah sudah ada data resident dengan nama yang sama
        $existingResident = Resident::where('name', $user->name)->first();

        return view('pages.account-request.approve-form', compact('user', 'existingResident'));
    }

    // Proses approve dengan menambahkan data penduduk
    /**
     * @param  int  $id
     */
    public function approve(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validasi data penduduk
        $validated = $request->validate([
            'nik' => ['required', 'min:16', 'max:16', 'unique:residents,nik'],
            'name' => ['required', 'max:100'],
            'gender' => ['required', 'in:male,female'],
            'birth_date' => ['required', 'date'],
            'birth_place' => ['required', 'max:100'],
            'address' => ['required', 'max:700'],
            'religion' => ['nullable', 'max:50'],
            'marital_status' => ['required', 'in:single,married,divorced,widowed'],
            'occupation' => ['nullable', 'max:100'],
            'phone' => ['nullable', 'max:15'],
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.min' => 'NIK harus 16 digit',
            'nik.max' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'name.required' => 'Nama harus diisi',
            'gender.required' => 'Jenis kelamin harus dipilih',
            'birth_date.required' => 'Tanggal lahir harus diisi',
            'birth_place.required' => 'Tempat lahir harus diisi',
            'address.required' => 'Alamat harus diisi',
            'marital_status.required' => 'Status perkawinan harus dipilih',
        ]);

        try {
            // Simpan data penduduk
            $resident = new Resident;
            $resident->nik = $validated['nik'];
            $resident->name = $validated['name'];
            $resident->gender = $validated['gender'];
            $resident->birth_date = $validated['birth_date'];
            $resident->birth_place = $validated['birth_place'];
            $resident->address = $validated['address'];
            $resident->religion = $validated['religion'] ?? null;
            $resident->marital_status = $validated['marital_status'];
            $resident->occupation = $validated['occupation'] ?? null;
            $resident->phone = $validated['phone'] ?? null;
            $resident->status = 'active';
            $resident->save();

            // Update status user menjadi approved
            $user->status = 'approved';
            $user->save();

            return redirect('/account-request')->with('success', 'Akun berhasil disetujui dan data penduduk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan data: '.$e->getMessage());
        }
    }

    /**
     * @param  int  $id
     */
    public function reject($id)
    {
        $user = User::find($id);
        if (! $user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $user->status = 'rejected';
        $user->save();

        return back()->with('success', 'Akun ditolak.');
    }
}
