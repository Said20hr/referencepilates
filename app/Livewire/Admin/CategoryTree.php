<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Component;

class CategoryTree extends Component
{
    /** IDs of expanded nodes */
    public array $expanded = [];

    /** ID being moved, set when "Move" modal opens */
    public ?int $movingId = null;

    /** Target parent ID chosen in the move modal */
    public ?int $moveTargetParentId = null;

    public bool $showMoveModal = false;

    // ── Expand / collapse ─────────────────────────────────────────

    public function toggle(int $id): void
    {
        if (in_array($id, $this->expanded)) {
            $this->expanded = array_values(
                array_filter($this->expanded, fn ($i) => $i !== $id)
            );
        } else {
            $this->expanded[] = $id;
        }
    }

    public function expandAll(): void
    {
        $this->expanded = Category::pluck('id')->toArray();
    }

    public function collapseAll(): void
    {
        $this->expanded = [];
    }

    // ── Reorder siblings (drag-drop within same parent) ───────────

    /**
     * Called from JS after a SortableJS drag within the same parent.
     * $orderedIds = all sibling IDs in new order.
     */
    public function reorder(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            Category::where('id', $id)->update(['order' => $index + 1]);
        }
    }

    // ── Move to different parent ──────────────────────────────────

    public function openMoveModal(int $id): void
    {
        $this->movingId          = $id;
        $this->moveTargetParentId = Category::find($id)?->parent_id;
        $this->showMoveModal     = true;
    }

    public function confirmMove(): void
    {
        if (!$this->movingId) return;

        $maxOrder = Category::where('parent_id', $this->moveTargetParentId)->max('order') ?? 0;

        Category::where('id', $this->movingId)->update([
            'parent_id' => $this->moveTargetParentId,
            'order'     => $maxOrder + 1,
        ]);

        $this->showMoveModal = false;
        $this->movingId      = null;
    }

    public function closeMoveModal(): void
    {
        $this->showMoveModal = false;
        $this->movingId      = null;
    }

    // ── Delete ────────────────────────────────────────────────────

    public function delete(int $id): void
    {
        // Re-parent children to the deleted node's parent
        $category = Category::find($id);
        if ($category) {
            Category::where('parent_id', $id)
                ->update(['parent_id' => $category->parent_id]);
            $category->delete();
        }
    }

    // ── Render ────────────────────────────────────────────────────

    public function render()
    {
        $roots = Category::with('children.children.children')
            ->whereNull('parent_id')
            ->orderBy('order')
            ->get();

        $moveOptions = Category::flatTreeOptions(excludeId: $this->movingId);

        return view('livewire.admin.category-tree', [
            'roots'       => $roots,
            'moveOptions' => $moveOptions,
        ]);
    }
}
