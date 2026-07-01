<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Référence Pilates</title>
    <style>
        @media only screen and (max-width:600px) {
            .rp-card  { width:100% !important; border-radius:0 !important; }
            .rp-pad   { padding-left:20px !important; padding-right:20px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f0ebe4; -webkit-text-size-adjust:100%;">

<table width="100%" cellpadding="0" cellspacing="0" role="presentation"
       style="background-color:#f0ebe4; padding:36px 12px; mso-table-lspace:0; mso-table-rspace:0;">
    <tr><td align="center">

            <table class="rp-card" width="560" cellpadding="0" cellspacing="0" role="presentation"
                   style="width:560px; max-width:560px; background:#ffffff; border-radius:20px; mso-table-lspace:0; mso-table-rspace:0; overflow:hidden;">

                {{-- ── Hero header ── --}}
                <tr>
                    <td style="background-color:#3d2b1f; padding:0; text-align:center; position:relative;">

                        {{-- Decorative top stripe --}}
                        <div style="height:3px; background:linear-gradient(90deg,#5a9e96 0%,#c8a96a 50%,#5a9e96 100%); font-size:0; line-height:0;">&nbsp;</div>

                        {{-- Logo block --}}
                        <div style="padding:32px 48px 24px;">
                            <img src="https://referencepilates.com/clients/assets/images/logo/Logo-blanc.svg"
                                 alt="Référence Pilates"
                                 width="180"
                                 style="display:block; margin:0 auto 16px auto; width:180px; max-width:180px; height:auto;"/>

                            {{-- Gold rule --}}
                            <div style="width:36px; height:1px; background-color:#c8a96a; margin:0 auto 16px auto; font-size:0; line-height:0;">&nbsp;</div>
                            {{-- Tagline --}}
                            <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:10px; font-weight:300; letter-spacing:3px; text-transform:uppercase; color:rgba(255,255,255,0.45);">
                                Bougez. Progressez. Durez.
                            </div>
                        </div>
                    </td>
                </tr>

                {{-- ── Teal accent bar ── --}}
                <tr>
                    <td style="background-color:#5a9e96; padding:10px 48px; text-align:center;">
                        <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:9px; font-weight:700; letter-spacing:4px; text-transform:uppercase; color:rgba(255,255,255,0.9);">
                            Espace Membre
                        </div>
                    </td>
                </tr>

                {{-- ── Body ── --}}
                <tr>
                    <td class="rp-pad"
                        style="padding:38px 48px 32px; background:#ffffff; border-bottom:1px solid #f0ebe4;">
                        <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:14px; font-weight:300; color:#4a3b33; line-height:1.9;">
                            {{ Illuminate\Mail\Markdown::parse($slot) }}
                        </div>
                    </td>
                </tr>

                {{-- ── Subcopy (no URL dump) ── --}}
                @isset($subcopy)
                    <tr>
                        <td class="rp-pad"
                            style="padding:16px 48px; background-color:#faf7f4; border-bottom:1px solid #f0ebe4;">
                            <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:11px; font-weight:300; color:#9a8b82; line-height:1.8; text-align:center;">
                                {{ $subcopy }}
                            </div>
                        </td>
                    </tr>
                @endisset

                {{-- ── Stats band ── --}}
                <tr>
                    <td style="background-color:#3d2b1f; padding:20px 48px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                            <tr>
                                <td align="center" style="padding:0 8px; border-right:1px solid rgba(255,255,255,0.1);">
                                    <div style="font-family:'Cinzel',Georgia,serif; font-size:18px; font-weight:400; color:#c8a96a; margin:0 0 3px 0;">67+</div>
                                    <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:9px; font-weight:300; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.5);">Cours</div>
                                </td>
                                <td align="center" style="padding:0 8px; border-right:1px solid rgba(255,255,255,0.1);">
                                    <div style="font-family:'Cinzel',Georgia,serif; font-size:18px; font-weight:400; color:#c8a96a; margin:0 0 3px 0;">2</div>
                                    <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:9px; font-weight:300; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.5);">Instructeurs</div>
                                </td>
                                <td align="center" style="padding:0 8px;">
                                    <div style="font-family:'Cinzel',Georgia,serif; font-size:18px; font-weight:400; color:#c8a96a; margin:0 0 3px 0;">100%</div>
                                    <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:9px; font-weight:300; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.5);">En ligne</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- ── Social links — text-based, no external images ── --}}
                <tr>
                    <td style="background-color:#f5f0eb; padding:18px 48px; text-align:center; border-top:1px solid #e8ddd0;">
                        <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:9px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:#a8998f; margin:0 0 14px 0;">
                            Suivez-nous
                        </div>
                        <table cellpadding="0" cellspacing="0" role="presentation" style="margin:0 auto;">
                            <tr>
                                {{-- Facebook --}}
                                <td style="padding:0 6px;">
                                    <a href="https://www.facebook.com/CYRILLE.PESCHER.Pilates" target="_blank"
                                       style="display:inline-block; width:36px; height:36px; background-color:#3d2b1f; border-radius:50%; text-align:center; text-decoration:none;">
                                        <table width="36" height="36" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr><td align="center" valign="middle" style="font-family:Georgia,serif; font-size:16px; font-weight:bold; color:#ffffff; line-height:36px;">f</td></tr>
                                        </table>
                                    </a>
                                </td>
                                {{-- Instagram --}}
                                <td style="padding:0 6px;">
                                    <a href="https://www.instagram.com/reference_pilates/" target="_blank"
                                       style="display:inline-block; width:36px; height:36px; background-color:#3d2b1f; border-radius:50%; text-align:center; text-decoration:none;">
                                        <table width="36" height="36" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr><td align="center" valign="middle" style="font-family:Georgia,serif; font-size:15px; font-weight:bold; color:#ffffff; line-height:36px;">IG</td></tr>
                                        </table>
                                    </a>
                                </td>
                                {{-- YouTube --}}
                                <td style="padding:0 6px;">
                                    <a href="https://www.youtube.com/channel/UCl--KCCs02eYZ2iS0bSKLDA" target="_blank"
                                       style="display:inline-block; width:36px; height:36px; background-color:#3d2b1f; border-radius:50%; text-align:center; text-decoration:none;">
                                        <table width="36" height="36" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr><td align="center" valign="middle" style="font-family:Georgia,serif; font-size:14px; font-weight:bold; color:#ffffff; line-height:36px;">▶</td></tr>
                                        </table>
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- ── Footer ── --}}
                <tr>
                    <td class="rp-pad"
                        style="padding:16px 48px 22px; text-align:center; background-color:#f0ebe4;">
                        <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:10px; font-weight:300; color:#b0a098; line-height:1.8; margin:0 0 4px 0;">
                            © {{ date('Y') }} Référence Pilates &nbsp;·&nbsp; Saint-Avertin, Tours, France
                        </div>
                        <div style="font-family:'Raleway',Helvetica,Arial,sans-serif; font-size:10px; font-weight:300; color:#b0a098; line-height:1.8; margin:0 0 12px 0;">
                            <a href="{{ route('policy') }}" target="_blank" style="color:#9a8b82; text-decoration:none;">Mentions légales</a>
                            &nbsp;·&nbsp;
                            <a href="{{ route('terms') }}" target="_blank" style="color:#9a8b82; text-decoration:none;">CGV</a>
                            &nbsp;·&nbsp;
                            <a href="{{ route('home') }}" target="_blank" style="color:#9a8b82; text-decoration:none;">referencepilates.com</a>
                        </div>
                        <div style="font-family:'Cinzel',Georgia,'Times New Roman',serif; font-size:9px; letter-spacing:4px; color:#c8a96a; text-transform:uppercase;">
                            Référence Pilates
                        </div>
                    </td>
                </tr>

                {{-- ── Bottom stripe ── --}}
                <tr>
                    <td height="3" style="height:3px; background:linear-gradient(90deg,#5a9e96 0%,#c8a96a 50%,#5a9e96 100%); font-size:0; line-height:0; border-radius:0 0 20px 20px;">&nbsp;</td>
                </tr>

            </table>

        </td></tr>
</table>

</body>
</html>
