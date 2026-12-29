<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Menampilkan daftar portofolio beserta relasi kategori dengan paginasi
     */
    public function index(): View
    {
        $portfolios = Portfolio::with('category')->latest('project_date')->paginate(10);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    /**
     * Menampilkan form tambah portofolio baru beserta daftar kategori
     */
    public function create(): View
    {
        $categories = Category::orderBy('name', 'asc')->get();

        return view('admin.portfolios.create', compact('categories'));
    }

    /**
     * Menyimpan portofolio baru ke database
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'  => ['required', 'exists:categories,id'],
            'title'        => ['required', 'string', 'max:200', 'unique:portfolios,title'],
            'client_name'  => ['nullable', 'string', 'max:150'],
            'project_date' => ['nullable', 'date'],
            'project_url'  => ['nullable', 'url', 'max:255'],
            'status'       => ['required', 'in:draft,published'],
            'description'  => ['required', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek portofolio "' . $validated['title'] . '" berhasil disimpan!');
    }

    /**
     * Menampilkan form edit portofolio (Route Model Binding)
     */
    public function edit(Portfolio $portfolio): View
    {
        $categories = Category::orderBy('name', 'asc')->get();

        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    /**
     * Memperbarui data portofolio di database
     */
    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'  => ['required', 'exists:categories,id'],
            'title'        => ['required', 'string', 'max:200', 'unique:portfolios,title,' . $portfolio->id],
            'client_name'  => ['nullable', 'string', 'max:150'],
            'project_date' => ['nullable', 'date'],
            'project_url'  => ['nullable', 'url', 'max:255'],
            'status'       => ['required', 'in:draft,published'],
            'description'  => ['required', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek "' . $portfolio->title . '" berhasil diperbarui!');
    }

    /**
     * Menghapus data portofolio dari database
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $title = $portfolio->title;
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portofolio "' . $title . '" telah dihapus dari sistem.');
    }
}