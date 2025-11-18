<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;

class PublicGalleryController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $sort = (string) $request->input('sort', 'latest');

        $builder = Collection::where('is_published', true)
            ->withCount('photos');

        if ($q !== '') {
            $builder->where('title', 'like', "%{$q}%");
        }

        switch ($sort) {
            case 'oldest':
                $builder->orderBy('id', 'asc');
                break;
            case 'name':
                $builder->orderBy('title');
                break;
            case 'featured':
                $builder->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id');
                break;
            case 'latest':
            default:
                $builder->orderByDesc('id');
                break;
        }

        $collections = $builder->paginate(8)->withQueryString();

        return view('gallery', compact('collections', 'q', 'sort'));
    }

    public function show(Collection $collection)
    {
        abort_unless($collection->is_published, 404);
        $collection->load('photos');
        return view('collection_show', compact('collection'));
    }
}
