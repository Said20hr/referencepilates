<div style="text-align:left;width:100%;">
    @foreach ($categories as $cat)
        <div style="
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:8px 0;
            padding-left:{{ $depth * 20 }}px;
            border-bottom:1px solid #f3f4f6;
        ">
            <div style="display:flex;align-items:center;gap:8px;">
                @if ($cat->children->isNotEmpty())
                    <span style="font-size:11px;color:#9ca3af;">▸</span>
                @endif

                <span style="font-size:13px;color:#111827;font-weight:500;">{{ $cat->name }}</span>

                <span style="font-size:11px;color:#9ca3af;">
                    {{ $cat->videos()->count() }} {{ Str::plural('vidéo', $cat->videos()->count()) }}
                </span>
            </div>

            <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;">
                <a href="{{ route('filament.admin.resources.categories.edit', $cat) }}"
                   style="color:#9ca3af;display:flex;"
                   onclick="event.stopPropagation()"
                   title="Modifier">
                    {!! $editIcon !!}
                </a>
                <button type="button"
                        style="color:#9ca3af;display:flex;background:none;border:none;cursor:pointer;padding:0;"
                        title="Supprimer">
                    {!! $trashIcon !!}
                </button>
            </div>
        </div>

        @if ($cat->children->isNotEmpty())
            @include('filament.tables.columns.category-children-list', [
                'categories' => $cat->children,
                'depth' => $depth + 1,
                'editIcon' => $editIcon,
                'trashIcon' => $trashIcon,
            ])
        @endif
    @endforeach
</div>
