<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\CategoryNode;
use Filament\Actions\Action as PageAction;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use SolutionForest\FilamentTree\Actions\Action;
use SolutionForest\FilamentTree\Actions\DeleteAction;
use SolutionForest\FilamentTree\Actions\EditAction;
use SolutionForest\FilamentTree\Resources\Pages\TreePage;

class CategoryTree extends TreePage
{
    protected static string $resource = CategoryResource::class;

    protected static int $maxDepth = 5;

    protected static ?string $title = 'Catégories';

    protected ?string $subheading = 'Glissez-déposez une catégorie pour changer son ordre ou la ranger sous une autre. Les vidéos suivent leur catégorie.';

    public function getModel(): string
    {
        return CategoryNode::class;
    }

    protected function getTreeQuery(): Builder
    {
        return CategoryNode::query()->withoutLoops()->withCount('videos');
    }

    public function getTreeRecordTitle(?Model $record = null): string
    {
        return (string) $record?->name;
    }

    public function getTreeRecordDescription(?Model $record = null): string|HtmlString|null
    {
        if (! $record) {
            return null;
        }

        $videos = (int) ($record->videos_count ?? $record->videos()->count());

        return $videos ? $videos.' '.Str::plural('vidéo', $videos) : 'Aucune vidéo';
    }

    public function getTreeRecordIcon(?Model $record = null): ?string
    {
        return $record?->parent_id ? null : 'heroicon-o-folder';
    }

    public function getNodeCollapsedState(?Model $record = null): bool
    {
        return true;
    }

    protected function getActions(): array
    {
        return [
            $this->getCreateAction()->label('Nouvelle catégorie principale')->icon(Heroicon::OutlinedPlus),
            PageAction::make('list')
                ->label('Vue en tableau')
                ->color('gray')
                ->icon(Heroicon::OutlinedTableCells)
                ->url(CategoryResource::getUrl('list')),
        ];
    }

    protected function getTreeActions(): array
    {
        return [
            Action::make('addChild')
                ->label('Ajouter une sous-catégorie')
                ->icon(Heroicon::OutlinedPlusCircle)
                ->iconButton()
                ->tooltip('Ajouter une sous-catégorie')
                ->modalHeading(fn (Model $record) => 'Nouvelle sous-catégorie de « '.$record->name.' »')
                ->schema([
                    \Filament\Forms\Components\TextInput::make('name')
                        ->label('Nom')
                        ->required()
                        ->maxLength(255),
                    \Filament\Forms\Components\Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->maxLength(500),
                ])
                ->action(function (Model $record, array $data) {
                    CategoryNode::create([
                        'name'        => $data['name'],
                        'slug'        => $this->uniqueSlug($data['name']),
                        'description' => $data['description'] ?? null,
                        'parent_id'   => $record->getKey(),
                        'order'       => (int) CategoryNode::max('order') + 1,
                    ]);

                    Notification::make()->title('Sous-catégorie ajoutée')->success()->send();
                    $this->dispatch('refreshTree');
                }),
            $this->getEditAction(),
            $this->getDeleteAction(),
        ];
    }

    protected function configureEditAction(EditAction $action): EditAction
    {
        return parent::configureEditAction($action)
            ->iconButton()
            ->slideOver()
            ->modalHeading('Modifier la catégorie');
    }

    protected function configureCreateAction(CreateAction $action): CreateAction
    {
        return parent::configureCreateAction($action)
            ->slideOver()
            ->mutateDataUsing(function (array $data) {
                $data['slug'] = $data['slug'] ?? $this->uniqueSlug($data['name']);

                return $data;
            });
    }

    /** A category that still holds videos or sub-categories can't be deleted, so no video is ever orphaned. */
    protected function configureDeleteAction(DeleteAction $action): DeleteAction
    {
        return parent::configureDeleteAction($action)
            ->iconButton()
            ->modalDescription('La catégorie sera supprimée. Elle doit être vide (aucune vidéo, aucune sous-catégorie).')
            ->before(function (Model $record, DeleteAction $action) {
                $hasVideos   = $record->videos()->exists();
                $hasChildren = CategoryNode::where('parent_id', $record->getKey())->exists();

                if ($hasVideos || $hasChildren) {
                    Notification::make()
                        ->title('Impossible de supprimer cette catégorie')
                        ->body($hasVideos
                            ? 'Elle contient encore des vidéos. Déplacez-les d\'abord dans une autre catégorie.'
                            : 'Elle contient des sous-catégories. Déplacez-les ou supprimez-les d\'abord.')
                        ->danger()
                        ->send();
                    $action->cancel();
                }
            });
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'categorie';
        $slug = $base;
        $i = 2;
        while (CategoryNode::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
