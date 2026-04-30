<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Category;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;

class InitializeController extends Controller
{
    public function initializeCategoriesOrders()
    {
        $categories = Category::all();
        if ($categories) {
            foreach ($categories as $category) {
                $category['order'] = $category['id'];
                $category->save();
            }
        }
        return back();
    }
    public function initializeVideosOrders()
    {
        $videos = Video::all();
        // dd(Arr::pluck($videos->toArray(), 'order'));
        // $arr = [];
        if ($videos) {
            foreach ($videos as $video) {
                $video->order = $video->id;
                $video->save();
                // array_push($arr, $video);
            }
            // dd(Arr::pluck($arr, 'order'));
        }


        return back();
    }
}
