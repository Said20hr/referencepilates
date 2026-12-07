<?php

namespace App\Http\Controllers\Client;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $blogs=Post::with('tags')->where('status', 'PUBLISHED')->latest()->get();
        $categories=Category::all();
        $tags=Tag::all();
        return view('client.blogs',compact('categories','blogs','tags'));
    }
    public function read($id = null)
    {
        if (! $id) {
            return redirect()->route('dashboard.blogs.index');
        }
        $blog = Post::where('status', 'PUBLISHED')->findOrFail($id);
        $recents= Post::where('status', 'PUBLISHED')->where('id','!=',$id)->inRandomOrder()->take(3)->get();
        $lies= Post::where('status', 'PUBLISHED')->where('id','!=',$id)->where('category_id',$blog->category_id)->take(3)->get();
        return view('client.blog-read', compact('blog','recents','lies'));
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
