<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplaintCategory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComplaintCategoryController extends Controller
{
    public function index()
    {
        $categories = ComplaintCategory::withCount('complaints', 'complaintTypes')->paginate(5)->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:complaint_categories,slug'],
            'description' => ['nullable', 'string'],
            'requires_payment' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        $validated['slug'] = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['name']);
        $validated['requires_payment'] = $request->boolean('requires_payment');
        $validated['is_active'] = $request->boolean('is_active', true);

        $category = ComplaintCategory::create($validated);

        ActivityLog::log('create_category', "Membuat kategori pengaduan: {$category->name}", 'ComplaintCategory', $category->id);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dibuat.');
    }

    public function edit(ComplaintCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ComplaintCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:complaint_categories,slug,' . $category->id],
            'description' => ['nullable', 'string'],
            'requires_payment' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        $validated['slug'] = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['name']);
        $validated['requires_payment'] = $request->boolean('requires_payment');
        $validated['is_active'] = $request->boolean('is_active', true);

        $category->update($validated);

        ActivityLog::log('update_category', "Mengupdate kategori pengaduan: {$category->name}", 'ComplaintCategory', $category->id);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(ComplaintCategory $category)
    {
        if ($category->complaints()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki pengaduan.');
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::log('delete_category', "Menghapus kategori pengaduan: {$name}", 'ComplaintCategory', null);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
