<?php

namespace App\Models;

use SolutionForest\FilamentTree\Concern\ModelTree;

/**
 * The categories table seen as a tree, for the admin drag-and-drop page only.
 * Kept apart from Category so the tree plugin's hooks (cascade deletes,
 * recursive children) never touch the rest of the site.
 */
class CategoryNode extends Category
{
    use ModelTree;

    protected $table = 'categories';

    protected $fillable = ['name', 'description', 'slug', 'picture', 'order', 'parent_id'];

    /** Relations inherited from Category keep using videos.category_id. */
    public function getForeignKey()
    {
        return 'category_id';
    }

    public static function defaultParentKey()
    {
        return null;
    }

    public function determineTitleColumnName(): string
    {
        return 'name';
    }

    public static function bootModelTree()
    {
        // Only the "give new records the next order number" part of the
        // plugin's boot: categories are never cascade-deleted from here.
        static::saving(function (self $model) {
            if ($model->parent_id === -1 || $model->parent_id === '' || $model->parent_id === 0) {
                $model->parent_id = null;
            }
            if (empty($model->order)) {
                $model->setHighestOrderNumber();
            }
        });
    }

    public function children(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(static::class, 'parent_id')
            ->whereColumn('categories.parent_id', '!=', 'categories.id')
            ->with('children')
            ->orderBy('order');
    }

    public function scopeWithoutLoops(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where(fn ($q) => $q->whereNull('parent_id')->orWhereColumn('parent_id', '!=', 'id'));
    }

    /** Self-parented rows would loop forever, so they are left out of the tree. */
    public static function buildSortQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return static::query()
            ->where(fn ($q) => $q->whereNull('parent_id')->orWhereColumn('parent_id', '!=', 'id'))
            ->orderBy('order');
    }
}
