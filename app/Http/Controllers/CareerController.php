<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function publicIndex()
    {
        $careers = Career::where('is_active', true)
            ->orderBy('nomor')
            ->orderBy('id')
            ->get();

        return view('public.career', compact('careers'));
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $query = Career::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nomor', 'like', "%{$search}%")
                    ->orWhere('divisi', 'like', "%{$search}%")
                    ->orWhere('posisi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('poin_1', 'like', "%{$search}%")
                    ->orWhere('poin_2', 'like', "%{$search}%")
                    ->orWhere('poin_3', 'like', "%{$search}%");
            });
        }

        $careers = $query
            ->orderBy('nomor')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.careers.kontrol', compact('careers'));
    }

    public function create()
    {
        $nextNomor = str_pad((string) (Career::count() + 1), 2, '0', STR_PAD_LEFT);

        return view('admin.careers.create', compact('nextNomor'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor'     => ['required', 'string', 'max:20'],
            'divisi'    => ['required', 'string', 'max:100'],
            'posisi'    => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'poin_1'    => ['nullable', 'string', 'max:255'],
            'poin_2'    => ['nullable', 'string', 'max:255'],
            'poin_3'    => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Career::create($validated);

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Data lowongan career berhasil ditambahkan.');
    }

    public function edit(Career $career)
    {
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career)
    {
        $validated = $request->validate([
            'nomor'     => ['required', 'string', 'max:20'],
            'divisi'    => ['required', 'string', 'max:100'],
            'posisi'    => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'poin_1'    => ['nullable', 'string', 'max:255'],
            'poin_2'    => ['nullable', 'string', 'max:255'],
            'poin_3'    => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $career->update($validated);

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Data lowongan career berhasil diperbarui.');
    }

    public function destroy(Career $career)
    {
        $career->delete();

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Data lowongan career berhasil dihapus.');
    }
}
