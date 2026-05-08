<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\VideoTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::with('tags');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        if ($request->filled('tag')) {
            $tag = trim((string) $request->tag);
            $query->whereHas('tags', fn($q) => $q->where('name', 'like', '%' . $tag . '%'));
        }

        if ($request->trang_thai !== null && $request->trang_thai !== '') {
            $query->where('status', (bool) $request->trang_thai);
        }

        $videos = $query->orderBy('id', 'desc')->get();
        $allTags = VideoTag::orderBy('name')->get();

        return view('admin.video.index', compact('videos', 'allTags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_file' => 'required|file|mimes:mp4,webm,mov|max:1572864',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'status' => 'required|in:0,1',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:video_tags,id',
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $videoPath = $request->file('video_file')->store('videos', 'public');
            $coverImagePath = $request->hasFile('cover_image')
                ? $request->file('cover_image')->store('video-covers', 'public')
                : null;

            $video = Video::create([
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug($validated['title']),
                'description' => $validated['description'] ?? null,
                'video_path' => $videoPath,
                'cover_image' => $coverImagePath,
                'status' => (bool) $validated['status'],
            ]);

            $tagIds = $validated['tag_ids'] ?? [];
            $video->tags()->sync($tagIds);

            return response()->json([
                'status' => true,
                'message' => 'Thêm video thành công',
            ]);
        });
    }

    public function edit($id)
    {
        $video = Video::with('tags')->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $video,
            'tag_ids' => $video->tags->pluck('id')->values(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_file' => 'nullable|file|mimes:mp4,webm,mov|max:1572864',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'status' => 'required|in:0,1',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:video_tags,id',
        ]);

        return DB::transaction(function () use ($request, $validated, $video) {
            if ($request->hasFile('video_file')) {
                Storage::disk('public')->delete($video->video_path);
                $video->video_path = $request->file('video_file')->store('videos', 'public');
            }

            if ($request->hasFile('cover_image')) {
                if ($video->cover_image) {
                    Storage::disk('public')->delete($video->cover_image);
                }
                $video->cover_image = $request->file('cover_image')->store('video-covers', 'public');
            }

            $video->title = $validated['title'];
            $video->slug = $this->generateUniqueSlug($validated['title'], $video->id);
            $video->description = $validated['description'] ?? null;
            $video->status = (bool) $validated['status'];
            $video->save();

            $tagIds = $validated['tag_ids'] ?? [];
            $video->tags()->sync($tagIds);

            return response()->json([
                'status' => true,
                'message' => 'Cập nhật video thành công',
            ]);
        });
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);

        DB::transaction(function () use ($video) {
            Storage::disk('public')->delete($video->video_path);
            if ($video->cover_image) {
                Storage::disk('public')->delete($video->cover_image);
            }
            $video->tags()->detach();
            $video->delete();
            $this->cleanupUnusedTags();
        });

        return response()->json([
            'status' => true,
            'message' => 'Xóa video thành công',
        ]);
    }

    public function storeTag(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:video_tags,name',
        ]);

        $tag = VideoTag::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueTagSlug($validated['name']),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Tạo tag thành công',
            'data' => $tag,
        ]);
    }

    public function destroyTag($id)
    {
        $tag = VideoTag::findOrFail($id);

        if ($tag->videos()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Tag đang được dùng trong video, không thể xóa',
            ], 422);
        }

        $tag->delete();

        return response()->json([
            'status' => true,
            'message' => 'Xóa tag thành công',
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $index = 1;

        while (Video::query()
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base . '-' . $index;
            $index++;
        }

        return $slug;
    }

    private function generateUniqueTagSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $index = 1;

        while (VideoTag::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $index;
            $index++;
        }

        return $slug;
    }

    private function cleanupUnusedTags(): void
    {
        VideoTag::doesntHave('videos')->delete();
    }
}
