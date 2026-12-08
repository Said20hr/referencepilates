<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Livewire\Public\Index\ShortVideos;
use App\Models\Category;
use App\Models\SEO;
use App\Models\ShortVideo;
use App\Http\Controllers\Public\CoursesController;
use Database\Seeders\ShortVideosSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class HomePageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $seo = SEO::where('route_url','/')->first();
        $categories = Category::where('parent_id',null)->orderBy('order','ASC')->get();

        // Free extracts, playable by everyone (no login), grouped by category.
        $clipData = [];
        $clips = collect();
        $names = $categories->pluck('name', 'id');
        foreach (ShortVideo::where('available', 1)->orderBy('id')->get()->groupBy('category_id') as $catId => $group) {
            $name = $names[$catId] ?? 'Extraits';
            $described = $group->map(fn ($c) => CoursesController::describeClip($c, $name))->values();
            $clipData[$catId] = ['name' => $name, 'clips' => $described->map(fn ($x) => ['title' => $x->title, 'coach' => $x->coach, 'src' => $x->src, 'poster' => $x->poster, 'sound' => $x->sound])];
            foreach ($described as $i => $x) {
                $clips->push((object) (['group' => $catId, 'index' => $i, 'category' => $name] + (array) $x));
            }
        }

        return view('public.index',compact('seo','categories','clipData','clips'));
    }

    /**
     *
     */
    public function contact()
    {
        $seo = SEO::where('route_url','contactez-nous')->first();
        return view('public.contact',compact('seo'));

    }
    /**
     *
     */
    public function AboutUs()
    {
        $seo = SEO::where('route_url','qui-sommes-nous')->first();
        return view('public.who-we-are',compact('seo'));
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
    public function show($id)
    {
        //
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
}
