<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
// use TCG\Voyager\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use App\Notifications\VideoRated;

class VideoController extends Controller
{
    public function rateVideo()
    {
        $user = User::find(3);
        $video = Video::find(1);
        // $user->notify(new VideoRated($video));
        $user->notifyAt(new VideoRated($video), Carbon::now()->addMinute());
        return view('client.courses');
    }
}
