<?php

namespace App\Filament\Resources\ShortVideos\Pages;

use App\Filament\Resources\ShortVideos\ShortVideoResource;
use Filament\Resources\Pages\ListRecords;

class ListShortVideos extends ListRecords
{
    protected static string $resource = ShortVideoResource::class;
}
