<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:24px 0 20px;">
    <tr>
        <td align="center">
            <a href="{{ $url }}"
               style="display:inline-block; background-color:#3d2b1f; color:#ffffff; text-decoration:none;
                      font-family:Helvetica, Arial, sans-serif; font-size:11px; font-weight:700;
                      letter-spacing:3px; text-transform:uppercase; padding:15px 40px; border-radius:999px;">
                {{ $slot }}
            </a>
        </td>
    </tr>
    @if (! empty($note))
    <tr>
        <td align="center" style="padding-top:8px;">
            <div style="font-family:Helvetica, Arial, sans-serif; font-size:10px; font-weight:300;
                        color:#a8998f; letter-spacing:1px; text-align:center;">
                {{ $note }}
            </div>
        </td>
    </tr>
    @endif
</table>
