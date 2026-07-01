@php
    $colors = [
        ['dot' => '#f43f5e', 'bg' => '#fff1f2', 'border' => '#fecdd3', 'text' => '#9f1239'],
        ['dot' => '#14b8a6', 'bg' => '#f0fdfa', 'border' => '#99f6e4', 'text' => '#115e59'],
        ['dot' => '#0ea5e9', 'bg' => '#f0f9ff', 'border' => '#bae6fd', 'text' => '#075985'],
        ['dot' => '#8b5cf6', 'bg' => '#f5f3ff', 'border' => '#ddd6fe', 'text' => '#5b21b6'],
        ['dot' => '#f59e0b', 'bg' => '#fffbeb', 'border' => '#fde68a', 'text' => '#92400e'],
    ];

    $category = $getRecord()->category;
    $chain = [];

    while ($category) {
        $chain[] = $category->name;
        $category = $category->parent;
    }

    $chain = array_reverse($chain);

    $pill = function ($label, $i) use ($colors) {
        $c = $colors[$i % count($colors)];

        return '<span style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:'
            . $c['text'] . ';background:' . $c['bg'] . ';border:1px solid ' . $c['border']
            . ';padding:5px 12px;border-radius:9999px;white-space:nowrap;max-width:100%;overflow:hidden;text-overflow:ellipsis;">'
            . '<span style="display:inline-block;width:8px;height:8px;border-radius:9999px;background:'
            . $c['dot'] . ';flex-shrink:0;"></span>'
            . '<span style="overflow:hidden;text-overflow:ellipsis;">' . e($label) . '</span></span>';
    };
@endphp

<div style="width:100%;max-width:280px;box-sizing:border-box;padding:8px 0;overflow:visible;">
    @if (empty($chain))
        <span style="font-size:12px;color:#9ca3af;font-style:italic;">— aucune catégorie —</span>
    @elseif (count($chain) === 1)
        {!! $pill($chain[0], 0) !!}
    @else
        <details style="width:100%;">
            <summary style="
                cursor:pointer;
                list-style:none;
                display:flex;
                align-items:center;
                gap:6px;
                font-size:12px;
                color:#6b7280;
                font-weight:500;
                white-space:nowrap;
                overflow:hidden;
                text-overflow:ellipsis;
            ">
                <span style="overflow:hidden;text-overflow:ellipsis;">{{ end($chain) }}</span>
                <span style="font-size:11px;color:#9ca3af;flex-shrink:0;">({{ count($chain) }} niveaux ▾)</span>
            </summary>

            <div style="display:flex;flex-direction:column;align-items:flex-start;gap:6px;margin-top:8px;width:100%;">
                @foreach ($chain as $i => $label)
                    {!! $pill($label, $i) !!}
                @endforeach
            </div>
        </details>
    @endif
</div>
