<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featuredMenus = Menu::latest()->take(6)->get();
        return view('public.home', compact('featuredMenus'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function menu(Request $request)
    {
        $kategori = $request->query('kategori');
        $query = Menu::query();

        if ($kategori && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        $menus = $query->orderBy('kode_menu')->get();
        $categories = Menu::select('kategori')->distinct()->pluck('kategori');

        return view('public.menu', compact('menus', 'categories', 'kategori'));
    }

    public function menuDetail(Menu $menu)
    {
        return view('public.menu-detail', compact('menu'));
    }

    public function career()
    {
        return view('public.career');
    }
}