<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\UserVideo;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return view('client.courses');
    }

    public function show($slug)
    {
        $video = Video::where('vimeo_link', $slug)->firstOrFail();

        $other_videos = Video::where('category_id', $video->category_id)
            ->where('id', '!=', $video->id)
            ->where('available', 1)
            ->inRandomOrder()->take(6)->get();

        // One row per member and video. Opening a video no longer marks it as
        // seen: the player reports progress and marks it seen near the end.
        $watch = UserVideo::where('user_id', auth()->id())
            ->where('video_id', $video->id)
            ->orderByDesc('seen')->orderByDesc('progress')
            ->first();

        if (! $watch) {
            $watch = UserVideo::create([
                'user_id'    => auth()->id(),
                'video_id'   => $video->id,
                'video_name' => $video->title,
                'seen'       => 0,
                'date'       => now(),
            ]);
        }

        $watch->forceFill(['last_watched_at' => now()])->save();

        // Resume where the member stopped, unless they had finished it.
        $resumeAt = $watch->isSeen() ? 0 : (int) $watch->position;

        return view('client.course-watch', compact('video', 'other_videos', 'watch', 'resumeAt'));
    }

    /**
     * Called by the player every few seconds and on pause/end.
     */
    public function progress(Request $request, Video $video): JsonResponse
    {
        $data = $request->validate([
            'seconds'  => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'numeric', 'min:1'],
        ]);

        $percent = (int) min(100, round($data['seconds'] / $data['duration'] * 100));

        $watch = UserVideo::firstOrCreate(
            ['user_id' => $request->user()->id, 'video_id' => $video->id],
            ['video_name' => $video->title, 'seen' => 0, 'date' => now()]
        );

        $watch->position        = (int) $data['seconds'];
        $watch->progress        = max((int) $watch->progress, $percent);
        $watch->last_watched_at = now();

        $finishedNow = $percent >= UserVideo::COMPLETE_AT;

        if ($finishedNow) {
            $watch->seen      = 1;
            $watch->completed = 1;
            $watch->progress  = 100;
            $watch->date      = now(); // last time it was watched to the end
        }

        $watch->save();

        if ($finishedNow) {
            \App\Models\PlannedSession::markWatched($request->user()->id, $video->id);
        }

        return response()->json(['progress' => $watch->progress, 'seen' => $watch->isSeen()]);
    }

    public function categories()
    {
        $categories = Category::all();

        return view('client.categories', compact('categories'));
    }

    public function categoryVideo(Category $category)
    {
        return redirect()->route('dashboard.courses.index', ['category' => $category->id]);
    }
}
