<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPhotoController extends Controller
{
    public function manage(Collection $collection)
    {
        $collection->load('photos');
        return view('admin.photos.manage', compact('collection'));
    }

    public function store(Request $request, Collection $collection)
    {
        $data = $request->validate([
            'image' => ['required','file','image','max:5120'],
            'caption' => ['nullable','string','max:255'],
            'alt' => ['nullable','string','max:255'],
            'sort_order' => ['nullable','integer'],
        ]);

        $path = $request->file('image')->store('photos', 'public');

        $collection->photos()->create([
            'image_url' => Storage::url($path),
            'caption' => $data['caption'] ?? null,
            'alt' => $data['alt'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
        return back()->with('ok','Foto ditambahkan');
    }

    public function destroy(Photo $photo)
    {
        // Attempt to delete stored file if it resides in public storage
        if (!empty($photo->image_url) && str_contains($photo->image_url, '/storage/')) {
            $relative = ltrim(str_replace('/storage/', '', $photo->image_url), '/');
            Storage::disk('public')->delete($relative);
        }
        $photo->delete();
        return back()->with('ok','Foto dihapus');
    }
}
