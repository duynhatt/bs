<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\VideoTag;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->get('q', ''));
        $tag = trim((string) $request->get('tag', ''));

        $videos = Video::with('tags')
            ->where('status', true)
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('title', 'like', '%' . $keyword . '%')
                        ->orWhere('description', 'like', '%' . $keyword . '%');
                });
            })
            ->when($tag !== '', function ($q) use ($tag) {
                $q->whereHas('tags', function ($sub) use ($tag) {
                    $sub->where('slug', $tag)->orWhere('name', 'like', '%' . $tag . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(9)
            ->appends($request->query());

        $tags = VideoTag::whereHas('videos', function ($q) {
            $q->where('status', true);
        })->orderBy('name')->get();

        return view('client.About', compact('videos', 'tags', 'keyword', 'tag'));
    }
}
