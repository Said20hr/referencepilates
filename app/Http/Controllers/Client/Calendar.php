<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\UserVideo;
use App\Models\Video;
use Illuminate\Http\Request;

class Calendar extends Controller
{
    public function index()
    {
        $videos     = Video::where('available', 1)->get(['title', 'id']);
        $user       = auth()->user();
        $user_video = UserVideo::where('user_id', $user->id)->get();

        return view('client.calendar', compact('videos', 'user_video'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'video' => 'required|exists:videos,id',
            'date'  => 'required|date',
        ]);

        $video = Video::findOrFail($request->video);

        UserVideo::create([
            'user_id'    => auth()->id(),
            'video_id'   => $video->id,
            'video_name' => $video->title,
            'seen'       => 0,
            'date'       => $request->date,
        ]);

        return redirect()->route('dashboard.calendar');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    /**
     * Called by drag & drop via fetch() — updates the date of a planned session.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $entry = UserVideo::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $entry->update(['date' => $request->date]);

        return response()->json(['success' => true]);
    }

    /**
     * Called by the delete button in the event detail modal.
     */
    public function destroy($id)
    {
        $entry = UserVideo::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $entry->delete();

        return redirect()->route('dashboard.calendar')
            ->with('success', 'Séance supprimée du planning.');
    }
}
