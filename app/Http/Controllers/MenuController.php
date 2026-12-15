<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Menu;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class MenuController extends Controller
{
    private array $protectedImages = [
        'Logo.png',
        'About.jpeg',
        'Home 1.jpg',
        'Home 2.jpg',
        'Home 3.jpg',
        'Home 4.jpg',
        'Bibimbap.jpg',
        'Bokkeumbap.jpg',
        'Bulgogi.jpg',
        'Japchae.jpg',
        'Jjajangmyeon.jpg',
        'Kimbap.jpg',
        'Korean Iced Latte.jpg',
        'Mandu.jpg',
        'Rapokki.jpg',
    ];

    public function dashboard()
    {
        $totalMenus = Menu::count();
        $totalUsers = User::count();
        $totalCategories = Menu::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct('kategori')
            ->count('kategori');
        $totalCareers = Career::count();
        $activeCareers = Career::where('is_active', true)->count();

        return view('admin.dashboard', compact(
            'totalMenus',
            'totalUsers',
            'totalCategories',
            'totalCareers',
            'activeCareers'
        ));
    }

    public function index()
    {
        $menus = Menu::orderBy('kode_menu')->get();

        return view('admin.menus.menu', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_menu' => 'required|string|max:20|unique:menus,kode_menu',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:1000',
            'deskripsi' => 'required|string',
            'level_pedas' => 'nullable|string|max:50',
        ], [
            'kode_menu.required' => 'ID/Kode Menu wajib diisi.',
            'kode_menu.unique' => 'ID/Kode Menu sudah digunakan.',
            'gambar.required' => 'Gambar menu wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'harga.required' => 'Harga wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images'), $filename);
            $validated['gambar'] = $filename;
        }

        if ($validated['kategori'] === 'Minuman') {
            $validated['level_pedas'] = null;
        }

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Data menu berhasil ditambahkan.');
    }

    public function show(Menu $menu)
    {
        return view('admin.menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'kode_menu' => 'required|string|max:20|unique:menus,kode_menu,' . $menu->id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:1000',
            'deskripsi' => 'required|string',
            'level_pedas' => 'nullable|string|max:50',
        ], [
            'kode_menu.required' => 'ID/Kode Menu wajib diisi.',
            'kode_menu.unique' => 'ID/Kode Menu sudah digunakan.',
            'gambar.image' => 'File harus berupa gambar.',
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'harga.required' => 'Harga wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $oldImage = $menu->gambar;
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images'), $filename);
            $validated['gambar'] = $filename;

            $stillUsedByOtherMenu = $oldImage
                ? Menu::where('id', '!=', $menu->id)->where('gambar', $oldImage)->exists()
                : false;

            if (
                $oldImage &&
                $oldImage !== $filename &&
                !in_array($oldImage, $this->protectedImages, true) &&
                !$stillUsedByOtherMenu &&
                File::exists(public_path('images/' . $oldImage))
            ) {
                File::delete(public_path('images/' . $oldImage));
            }
        }

        if ($validated['kategori'] === 'Minuman') {
            $validated['level_pedas'] = null;
        }

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $oldImage = $menu->gambar;
        $menu->delete();

        $stillUsedByOtherMenu = $oldImage
            ? Menu::where('gambar', $oldImage)->exists()
            : false;

        if (
            $oldImage &&
            !in_array($oldImage, $this->protectedImages, true) &&
            !$stillUsedByOtherMenu &&
            File::exists(public_path('images/' . $oldImage))
        ) {
            File::delete(public_path('images/' . $oldImage));
        }

        return redirect()->route('admin.menus.index')
            ->with('success', 'Data menu berhasil dihapus.');
    }

    public function exportPdf()
    {
        ini_set('memory_limit', '512M');
        set_time_limit(120);

        $menus = Menu::orderBy('kode_menu')->get();

        $pdf = Pdf::loadView('admin.menus.pdf', compact('menus'))
            ->setPaper('a4', 'landscape')
            ->setOption('isRemoteEnabled', true);

        return $pdf->stream('Laporan_Data_Menu_OPPA_EATS_251011700508.pdf');
    }

    public function users()
    {
        $users = User::orderBy('id')->get();

        return view('admin.users.user', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:50',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip (-), atau underscore (_).',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'] ?? 'admin',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data user berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip (-), atau underscore (_).',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'] ?? ($user->role ?? 'admin'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Akun yang sedang login tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Data user berhasil dihapus.');
    }

    public function exportUsersPdf()
    {
        ini_set('memory_limit', '512M');
        set_time_limit(120);

        $users = User::orderBy('id')->get();

        $pdf = Pdf::loadView('admin.users.pdf', compact('users'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Data_User_OPPA_EATS_251011700508.pdf');
    }
}
