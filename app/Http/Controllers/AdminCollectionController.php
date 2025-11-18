<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminCollectionController extends Controller
{
    public function index()
    {
        $collections = Collection::orderBy('sort_order')->orderByDesc('id')->get();
        return view('admin.collections.index', compact('collections'));
    }

    public function create()
    {
        return view('admin.collections.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'category' => ['nullable','string','max:100'],
            'cover' => ['nullable','file','image','max:5120'],
            'description' => ['nullable','string'],
            'is_published' => ['nullable','boolean'],
            'is_featured' => ['nullable','boolean'],
            'sort_order' => ['nullable','integer'],
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $payload = [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'category' => $data['category'] ?? null,
            'description' => $data['description'] ?? null,
            'is_published' => $data['is_published'],
            'is_featured' => $data['is_featured'],
            'sort_order' => $data['sort_order'],
        ];
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
            $payload['cover_url'] = Storage::url($path);
        }
        Collection::create($payload);
        return redirect()->route('admin.collections.index')->with('ok','Koleksi ditambahkan');
    }

    public function edit(Collection $collection)
    {
        return view('admin.collections.edit', compact('collection'));
    }

    public function update(Request $request, Collection $collection)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'category' => ['nullable','string','max:100'],
            'cover' => ['nullable','file','image','max:5120'],
            'description' => ['nullable','string'],
            'is_published' => ['nullable','boolean'],
            'is_featured' => ['nullable','boolean'],
            'sort_order' => ['nullable','integer'],
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $payload = [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'category' => $data['category'] ?? null,
            'description' => $data['description'] ?? null,
            'is_published' => $data['is_published'],
            'is_featured' => $data['is_featured'],
            'sort_order' => $data['sort_order'],
        ];
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
            $payload['cover_url'] = Storage::url($path);
        }
        $collection->update($payload);
        return redirect()->route('admin.collections.index')->with('ok','Koleksi diperbarui');
    }

    public function destroy(Collection $collection)
    {
        $collection->delete();
        return redirect()->route('admin.collections.index')->with('ok','Koleksi dihapus');
    }
}
