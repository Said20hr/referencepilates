<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Contenu';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'FAQ';

    protected static ?string $modelLabel = 'question';

    protected static ?string $pluralModelLabel = 'questions fréquentes';

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('question')->label('Question')->required()->maxLength(255),
            RichEditor::make('answer')->label('Réponse')->required()
                ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo'])
                ->helperText('Dans l\'espace membre, {statut} est remplacé par l\'état de l\'abonnement du membre et {prix} par le prix de la formule.'),
            Grid::make(2)->schema([
                Select::make('group')->label('Rubrique')->required()->default('Pratique')
                    ->options(array_combine(Faq::GROUPS, Faq::GROUPS))->native(false)
                    ->helperText('Onglet de la page FAQ de l\'espace membre.'),
                Select::make('placement')->label('Afficher sur')->required()->default('member')
                    ->options(Faq::PLACEMENTS)->native(false),
                TextInput::make('link_label')->label('Texte du bouton (optionnel)')->maxLength(80)->placeholder('Mon abonnement'),
                TextInput::make('link_url')->label('Lien du bouton (optionnel)')->maxLength(255)->placeholder('/mon-espace/abonnement')
                    ->helperText('Adresse complète ou chemin commençant par /.'),
                TextInput::make('position')->label('Ordre')->numeric()->default(fn () => ((int) Faq::max('position')) + 10)
                    ->helperText('Les plus petits nombres s\'affichent en premier.'),
                Toggle::make('is_published')->label('Publiée')->default(true)->inline(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('question')->label('Question')->searchable()->wrap()->weight('semibold'),
                TextColumn::make('group')->label('Rubrique')->badge()->color('gray')->sortable(),
                TextColumn::make('placement')->label('Affichée sur')->badge()
                    ->formatStateUsing(fn (string $state) => Faq::PLACEMENTS[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) { 'home' => 'warning', 'both' => 'success', default => 'info' }),
                ToggleColumn::make('is_published')->label('Publiée'),
            ])
            ->filters([
                SelectFilter::make('placement')->label('Affichée sur')->options(Faq::PLACEMENTS),
                SelectFilter::make('group')->label('Rubrique')->options(array_combine(Faq::GROUPS, Faq::GROUPS)),
            ])
            ->headerActions([
                CreateAction::make()->label('Nouvelle question')->slideOver()->modalWidth('2xl'),
            ])
            ->recordActions([
                EditAction::make()->slideOver()->modalWidth('2xl'),
                DeleteAction::make(),
            ])
            ->toolbarActions([DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ListFaqs::route('/')];
    }
}
