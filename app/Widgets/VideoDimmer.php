<?php

namespace App\Widgets;

use App\Models\Video;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use TCG\Voyager\Facades\Voyager;
use TCG\Voyager\Widgets\BaseDimmer;

class VideoDimmer extends BaseDimmer
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $count = Video::get()->count();
        $string = 'Vidéos';

        return view('voyager::dimmer', array_merge($this->config, [
            'icon'   => 'voyager-youtube-play',
            'title'  => "{$count} {$string}",
            'text'   => __('Vous avez ' . $count . ' vidéos enregistrés. Cliquez sur le bouton ci-dessous pour afficher toutes les vidéos.'),
            'button' => [
                'text' => __('Voir toutes les vidéos'),
                'link' => route('voyager.videos.index'),
            ],
            'image' => asset('guest/img/photo pour présentation Pilates.webp'),
        ]));
    }

    /**
     * Determine if the widget should be displayed.
     *
     * @return bool
     */
    public function shouldBeDisplayed()
    {
        return Auth::user()->can('browse', Voyager::model('Page'));
    }
}
