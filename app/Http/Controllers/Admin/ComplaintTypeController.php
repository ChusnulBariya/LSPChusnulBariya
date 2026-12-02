<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplaintType;
use App\Models\ComplaintCategory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComplaintTypeController extends Controller
{
    public function index()
    {
        $types = ComplaintType::with('category')->paginate(5)->withQueryString();
        return view('admin.types.index', compact('types'));
    }

    public function create()
    {
        $categories = ComplaintCategory::where('is_active', true)->get();
        return view('admin.types.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:complaint_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable'],
        ]);

        $validated['slug'] = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $type = ComplaintType::create($validated);

        ActivityLog::log('create_complaint_type', "Membuat jenis kendala: {$type->name}", 'ComplaintType', $type->id);

        return redirect()->route('admin.types.index')->with('success', 'Jenis kendala berhasil dibuat.');
    }

    public function edit(ComplaintType $type)
    {
        $categories = ComplaintCategory::where('is_active', true)->get();
        return view('admin.types.edit', compact('type', 'categories'));
    }

    public function update(Request $request, ComplaintType $type)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:complaint_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable'],
        ]);

        $validated['slug'] = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $type->update($validated);

        ActivityLog::log('update_complaint_type', "Mengupdate jenis kendala: {$type->name}", 'ComplaintType', $type->id);

        return redirect()->route('admin.types.index')->with('success', 'Jenis kendala berhasil diperbarui.');
    }

    public function destroy(ComplaintType $type)
    {
        if ($type->complaints()->exists()) {
            return back()->with('error', 'Jenis kendala tidak dapat dihapus karena masih digunakan.');
        }

        $name = $type->name;
        $type->delete();

        ActivityLog::log('delete_complaint_type', "Menghapus jenis kendala: {$name}", 'ComplaintType', null);

        return redirect()->route('admin.types.index')->with('success', 'Jenis kendala berhasil dihapus.');
    }
}
