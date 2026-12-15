<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MenuApiController extends Controller
{
    private array $protectedImages = [
        'Logo.png',
        'About.jpeg',
        'Home 1.jpg',
        'Home 2.jpg',
        'Home 3.jpg',
        'Home 4.jpg',
        'ic.jpg',
        'lr.png',
        'mq.jpg',
        'r1998.jpg',
        'Bibimbap.jpg',
        'Bokkeumbap.jpg',
        'Bulgogi.jpg',
        'Japchae.jpg',
        'Jjajangmyeon.jpg',
        'Kimbap.jpg',
        'Korean Iced Latte.jpg',
        'Latte.jpg',
        'Mandu.jpg',
        'Rapokki.jpg',
        'Strawberry Smoothies.jpg',
        'Sundubu Jigae.jpg',
    ];

    private function generateUniqueUsername(string $email, ?string $customUsername = null): string
    {
        $base = $customUsername ?: Str::slug(explode('@', $email)[0], '_');
        $base = $base !== '' ? $base : 'user';

        $username = $base;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . '_' . $counter++;
        }

        return $username;
    }

    // --- AUTH / REGISTRASI / LOGIN API ---

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'nullable|string|max:50|alpha_dash|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:50',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $username = $this->generateUniqueUsername($validated['email'], $validated['username'] ?? null);
        $token = Str::random(60);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $username,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'] ?? 'admin',
            'password' => Hash::make($validated['password']),
            'api_token' => $token,
        ]);

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Registrasi user berhasil.',
            'token' => $token,
            'data' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $loginInput = $request->input('login')
            ?? $request->input('email')
            ?? $request->input('username');

        $request->merge(['login_input' => $loginInput]);

        $request->validate([
            'login_input' => 'required|string',
            'password' => 'required|string',
        ]);

        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $loginInput)->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'status' => false,
                'message' => 'Email/Username atau password salah.',
            ], 401);
        }

        $token = Str::random(60);
        $user->update(['api_token' => $token]);

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Login API berhasil.',
            'token' => $token,
            'data' => $user,
        ], 200);
    }

    // --- MENUS API ---

    public function menusIndex(Request $request)
    {
        $query = Menu::orderBy('kode_menu');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_menu', 'like', "%{$search}%")
                  ->orWhere('nama_menu', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $menus = $query->get()->map(function ($menu) {
            $menu->gambar_url = $menu->gambar ? asset('images/' . $menu->gambar) : null;
            return $menu;
        });

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Data menu berhasil diambil.',
            'data' => $menus,
        ], 200);
    }

    public function menusShow(Menu $menu)
    {
        $menu->gambar_url = $menu->gambar ? asset('images/' . $menu->gambar) : null;

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Detail menu berhasil diambil.',
            'data' => $menu,
        ], 200);
    }

    public function menusStore(Request $request)
    {
        $validated = $request->validate([
            'kode_menu' => 'required|string|max:20|unique:menus,kode_menu',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:1000',
            'deskripsi' => 'required|string',
            'level_pedas' => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images'), $filename);
            $validated['gambar'] = $filename;
        } elseif (empty($validated['gambar'])) {
            $validated['gambar'] = 'Bibimbap.jpg';
        }

        if ($validated['kategori'] === 'Minuman') {
            $validated['level_pedas'] = null;
        }

        $menu = Menu::create($validated);
        $menu->gambar_url = asset('images/' . $menu->gambar);

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Data menu berhasil ditambahkan.',
            'data' => $menu,
        ], 201);
    }

    public function menusUpdate(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'kode_menu' => 'required|string|max:20|unique:menus,kode_menu,' . $menu->id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:1000',
            'deskripsi' => 'required|string',
            'level_pedas' => 'nullable|string|max:50',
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
        $menu->gambar_url = $menu->gambar ? asset('images/' . $menu->gambar) : null;

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Data menu berhasil diperbarui.',
            'data' => $menu,
        ], 200);
    }

    public function menusDestroy(Menu $menu)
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

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Data menu berhasil dihapus.',
        ], 200);
    }

    // --- USERS API ---

    public function usersIndex()
    {
        $users = User::orderBy('id')->get();

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Data user berhasil diambil.',
            'data' => $users,
        ], 200);
    }

    public function usersShow(User $user)
    {
        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Detail user berhasil diambil.',
            'data' => $user,
        ], 200);
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'nullable|string|max:50|alpha_dash|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:50',
            'password' => 'required|string|min:6',
        ]);

        $username = $this->generateUniqueUsername($validated['email'], $validated['username'] ?? null);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $username,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'] ?? 'admin',
            'password' => Hash::make($validated['password']),
            'api_token' => Str::random(60),
        ]);

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'User berhasil ditambahkan.',
            'data' => $user,
        ], 201);
    }

    public function usersUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'nullable|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $this->generateUniqueUsername($validated['email'], $validated['username'] ?? $user->username),
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'] ?? ($user->role ?? 'admin'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Data user berhasil diperbarui.',
            'data' => $user,
        ], 200);
    }

    public function usersDestroy(User $user)
    {
        $user->delete();

        return response()->json([
            'success' => true,
            'status' => true,
            'message' => 'Data user berhasil dihapus.',
        ], 200);
    }
}
