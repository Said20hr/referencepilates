<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ShortVideosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '731327242',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '730598052',
                'thumbnail' => 'clients/assets/images/episodes/cyrille.jpg',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '729145479',
                'thumbnail' => 'clients/assets/images/episodes/cyrille2.jpg',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '730181516',
                'thumbnail' => 'clients/assets/images/episodes/saida.jpg',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '723658039',
                'thumbnail' => 'clients/assets/images/episodes/saida1.jpg',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '729475176',
                'thumbnail' => 'clients/assets/images/episodes/saida2.jpg',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '726713693',
                'thumbnail' => 'clients/assets/images/episodes/cyrille_pescher.webp',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '725689736',
                'thumbnail' => 'clients/assets/images/episodes/saida.jpg',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '708791059',
                'thumbnail' => 'clients/assets/images/episodes/saida2.jpg',
            ]
        );
        DB::table('short_videos')->insert(
            [
                'vimeo_link' => '726444527',
                'thumbnail' => 'clients/assets/images/episodes/saida3.jpg',
            ]
        );
    }
}
