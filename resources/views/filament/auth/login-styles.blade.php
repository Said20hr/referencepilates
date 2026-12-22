{{-- Admin login: the site's photo, warm overlay and brand colours. Scoped to the login page. --}}
<style>
    .fi-simple-layout {
        background: linear-gradient(135deg, rgba(42,30,22,.86), rgba(47,95,88,.78)),
                    url('{{ \App\Models\SiteContent::authBackground() }}') center / cover no-repeat fixed !important;
    }
    .fi-simple-main {
        border-radius: 22px !important;
        box-shadow: 0 30px 80px -30px rgba(0,0,0,.65) !important;
        border: 1px solid rgba(255,255,255,.08);
    }
    .fi-simple-header-heading { font-family: 'Fraunces', Georgia, serif; font-weight: 500 !important; letter-spacing: .01em; }
    .rp-admin-login-note { margin-top: 1.25rem; text-align: center; font-size: .8rem; color: #9ca3af; }
    .rp-admin-login-note a { color: #5eb3a8; font-weight: 600; }
    .rp-admin-login-badge { display:flex; justify-content:center; margin-bottom: .25rem; }
    .rp-admin-login-badge span { font-size: 10px; letter-spacing: .22em; text-transform: uppercase; font-weight: 700; color: #c8a96a; }
</style>
