<?php

namespace App\Filament\Resources\ShortVideos;

use App\Filament\Resources\ShortVideos\Pages\ListShortVideos;
use App\Http\Controllers\Public\CoursesController;
use App\Models\Category;
use App\Models\ShortVideo;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Free extracts shown on the public videos page. Admins can show or hide them and
 * move them to another category. No upload and no delete here: the files stay untouched.
 */
class ShortVideoResource extends Resource
{
    protected static ?string $model = ShortVideo::class;

    protected static ?string $slug = 'extraits';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static string|UnitEnum|null $navigationGroup = 'Contenu';

    protected static ?string $navigationLabel = 'Extraits des vidéos';

    protected static ?string $modelLabel = 'extrait';

    protected static ?string $pluralModelLabel = 'extraits des vidéos';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Select::make('category_id')->label('Catégorie')->required()->native(false)
                ->options(fn () => Category::whereNull('parent_id')->orderBy('order')->pluck('name', 'id')),
            Toggle::make('available')->label('Visible sur la page Nos vidéos'),
            Toggle::make('son')->label('Avec le son'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')->label('')->disk('public')->imageWidth(112)->imageHeight(64),
                TextColumn::make('title')->label('Extrait')->weight('semibold')
                    ->state(fn (ShortVideo $r) => CoursesController::describeClip($r, '')->title)
                    ->description(fn (ShortVideo $r) => ($coach = CoursesController::describeClip($r, '')->coach) ? 'Avec '.$coach : null),
                TextColumn::make('category.name')->label('Catégorie')->wrap()->sortable(),
                ToggleColumn::make('available')->label('Visible'),
                ToggleColumn::make('son')->label('Son'),
            ])
            ->defaultSort('category_id')
            ->recordActions([
                Action::make('watch')->label('Voir')->icon(Heroicon::OutlinedPlay)->color('gray')
                    ->url(fn (ShortVideo $r) => CoursesController::describeClip($r, '')->src, shouldOpenInNewTab: true),
                EditAction::make()->slideOver(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListShortVideos::route('/')];
    }
}
