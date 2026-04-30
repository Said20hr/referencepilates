<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            @if (trim($slot) === 'Reference-Pilates')
                <img src="{{ asset('/guest/img/logo/Logo-noir-svg.png') }}" class="logo" style="width: 150px!important;height: 40px !important;">
            @else
                {{ $slot }}
            @endif
        </a>
    </td>
</tr>
