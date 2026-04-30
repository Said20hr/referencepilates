<?php

namespace App\Http\Controllers\Client;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\UserVideo;
use App\View\Components\layouts\auth;
use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Str;
use App\Models\SeenVideo;
use Carbon\Carbon;
class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //\Log::info('DASH');
        // $user = auth()->user();
        //  $subcount=$user->subs->count();
        // foreach($user->subs as $subscription){
        //     // dd($subscription);
        //     //  $subscription;
        //     if(!$subscription->status=='canceled'){
        //         echo 'test it heree';
        //         if((!is_null($subscription->ends_at) && Carbon::parse($subscription->ends_at)>Carbon::now()) || (!is_null($subscription->trial_ends_at) && Carbon::parse($subscription->trial_ends_at)>Carbon::now())){
        //             // return $next($request);
        //             // break;

        //             echo 'in second if';
        //         }
        //     }
        // }

        // die;
        return view('client.courses');
    }

    public function test()
    {

        return view('client.courses');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {

        $video = Video::where('vimeo_link',$slug)->firstOrFail();


        $other_videos = Video::where('category_id',$video->category_id)
            ->where('id','!=',$video->id)
            ->inRandomOrder()->take(6)->get();
        UserVideo::firstOrCreate([
            'user_id' => auth()->user()->id,
            'video_id' => $video->id,
            'video_name' => $video->title,
            'seen' => 1,
            'date' => now(),
        ]);
        return view('client.course-watch', compact('video','other_videos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function categories()
    {
        $categories = Category::all();
        return view('client.categories',compact('categories'));
    }
}
