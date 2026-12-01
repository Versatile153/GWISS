<?php

namespace App\Http\Controllers;

use App\Models\VideoResource;
use Illuminate\Http\Request;

class VideoResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = VideoResource::approved()->latest('published_at');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('subject', 'like', "%{$q}%");
            });
        }

        $videos     = $query->paginate(12)->withQueryString();
        $featured   = VideoResource::approved()->featured()->latest('published_at')->first();
        $categories = VideoResource::approved()->select('category')->distinct()->pluck('category');
        $levels     = VideoResource::approved()->whereNotNull('level')->select('level')->distinct()->pluck('level');

        return view('pages.video-resources.index', compact('videos', 'featured', 'categories', 'levels'));
    }

    public function show(VideoResource $video)
    {
        abort_unless($video->status === 'approved' && $video->published_at, 404);

        $video->increment('views');

        $related = VideoResource::approved()
            ->where('id', '!=', $video->id)
            ->where(function ($q) use ($video) {
                $q->where('category', $video->category)
                  ->orWhere('subject', $video->subject);
            })
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('pages.video-resources.show', compact('video', 'related'));
    }
}