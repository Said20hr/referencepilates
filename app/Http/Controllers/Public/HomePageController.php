<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Livewire\Public\Index\ShortVideos;
use App\Models\Category;
use App\Models\SEO;
use App\Models\ShortVideo;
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
        return view('public.index',compact('seo','categories'));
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
