<aside class="sidenav px-2 bg-slate-900 navbar navbar-vertical navbar-expand-xs border-0 fixed-start" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="flex items-center justify-center px-4 py-4 opacity-80 hover:opacity-100 cursor-pointer hover:animate-pulse transform duration-200" href="{{route('admin.dashboard')}}">
            <img src="{{asset('assets/images/pilates.png')}}" class="h-12 w-48" alt="main_logo">
        </a>
    </div>
    <hr class="horizontal white mt-4">
    <div class="collapse navbar-collapse w-auto h-auto h-100 pt-2 pb-4" id="sidenav-collapse-main">
        <ul class="navbar-nav overflow-x-hidden">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link  {{ request()->is('admin') ? 'active' : '' }}" >
                    <div class="icon icon-shape bg-gray-200 icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-shop text-sm text-danger  opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-3">{{__('Tableau de bord')}}</span>
                </a>
            </li>
            <h6 class="ps-3 my-2 text-uppercase text-xs font-weight-bolder text-gray-400 pt-1">{{__('Gestion des services')}}</h6>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#pagesExamples" class="nav-link {{ (request()->is('admin/members/users*')) ? 'active' : '' }}" aria-controls="pagesExamples" role="button" aria-expanded="false">
                    <div class="icon icon-shape bg-gray-200 icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-3">Gestion des utilisateurs</span>
                </a>
                <div class="collapse {{ (request()->is('admin/members*')) ? 'show' : '' }}" id="pagesExamples">
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.roles.index') }}">
                                <span class="sidenav-mini-icon"> R </span>
                                <span class="sidenav-normal {{ (request()->is('admin/members/roles')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> Roles<b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.users.index') }}">
                                <span class="sidenav-mini-icon"> T </span>
                                <span class="sidenav-normal {{ (request()->is('admin/members/users')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> Members<b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.users.subscribers') }}">
                                <span class="sidenav-mini-icon"> A </span>
                                <span class="sidenav-normal {{ (request()->is('admin/members/subscribers')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> {{ __('Abonnées') }}<b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.users.vip') }}">
                                <span class="sidenav-mini-icon"> V </span>
                                <span class="sidenav-normal {{ (request()->is('admin/members/vip')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> {{ __('Members VIP') }}<b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.users.blocked') }}">
                                <span class="sidenav-mini-icon"> B </span>
                                <span class="sidenav-normal {{ (request()->is('admin/members/blocked')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> {{__('Liste des bloqués')}}<b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#pagesCourses" class="nav-link {{ (request()->is('admin/cours/courses*')) ? 'active' : ' ' }}" aria-controls="pagesExamples" role="button" aria-expanded="false">
                    <div class="icon icon-shape bg-gray-200 bg-success icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-book-bookmark text-sm opacity-10" style="color:yellowgreen"></i>
                    </div>
                    <span class="nav-link-text ms-3">{{__('Vidéos')}}</span>
                </a>
                <div class="collapse {{ (request()->is('admin/cours*')) ? 'show' : ' ' }}" id="pagesCourses">
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route( 'admin.courses.overview' ) }}">
                                <span class="sidenav-mini-icon"> O </span>
                                <span class="sidenav-normal {{ (request()->is('admin/cours/overview')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> {{__('Général')}} <b class="caret text-white"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route( 'admin.categories.index' ) }}">
                                <span class="sidenav-mini-icon"> C </span>

                                <span class="sidenav-normal {{ (request()->is('admin/cours/categories/*') || request()->is('admin/cours/categories')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> Catégories  <b class="caret"></b></span>

                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route( 'admin.tags.index' ) }}">
                                <span class="sidenav-mini-icon"> C </span>
                                <span class="sidenav-normal {{ request()->is('admin/cours/tags*') ? ' font-bold text-slate-200': 'opacity-7 ' }}"> Tags <b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.courses.index') }}">
                                <span class="sidenav-mini-icon"> C </span>
                                <span class="sidenav-normal {{ (request()->is('admin/cours/courses')) ? 'font-semibold text-slate-200': 'opacity-7 ' }}"> Cours <b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.reviews.index') }}">
                                <span class="sidenav-mini-icon"> C </span>
                                <span class="sidenav-normal {{ (request()->is('admin/cours/reviews')) ? 'font-semibold text-slate-200': 'opacity-7 ' }}"> Commentaires et avis <b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.users.coaches') }}" class="nav-link {{ (request()->is('admin/coaches*')) ? 'active' : '' }} ">
                    <div class="icon icon-shape bg-gray-200 icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-user-run text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-3">{{__('Coaches')}}</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#ecommerceExamples" class="nav-link {{ (request()->is('admin/subs*')) ? 'active' : '' }}" aria-controls="ecommerceExamples" role="button" aria-expanded="false">
                    <div class="icon icon-shape bg-gray-200 icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-credit-card text-info text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-3">{{__('Abonnements')}}</span>
                </a>
                <div class="collapse {{ (request()->is('admin/subs*')) ? 'show' : '' }}" id="ecommerceExamples">
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.subscriptions.statistics') }}">
                                <span class="sidenav-mini-icon"> P </span>
                                <span class="sidenav-normal  {{ (request()->is('admin/subs/statistics')) ? ' font-semibold text-slate-200' : 'opacity-7' }}">
                                    {{__('Paiements')}} </span>
                            </a>
                        </li>
                         <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.subscriptions.historique') }}">
                                <span class="sidenav-mini-icon"> F </span>
                                <span class="sidenav-normal  {{ (request()->is('admin/subs/historique')) ? ' font-semibold text-slate-200' : 'opacity-7' }}"> {{__('Factures')}} </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <h6 class="ps-3 my-2 text-uppercase text-xs font-weight-bolder text-gray-400 pt-1">{{__('Paramétres')}}</h6>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#pagescontenu" class="nav-link {{ (request()->is('admin/cours/content*')) ? 'active' : ' ' }}" aria-controls="pagesExamples" role="button" aria-expanded="false">
                    <div class="icon icon-shape bg-gray-200 bg-success icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-album-2 text-danger text-sm opacity-10" style="color:yellowgreen"></i>
                    </div>
                    <span class="nav-link-text ms-3">Gestion de contenu</span>
                </a>
                <div class="collapse {{ (request()->is('admin/cours*')) ? 'show' : ' ' }}" id="pagescontenu">
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route( 'admin.courses.overview' ) }}">
                                <span class="sidenav-mini-icon"> O </span>
                                <span class="sidenav-normal {{ (request()->is('admin/cours/overview')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> Textes <b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route( 'admin.courses.overview' ) }}">
                                <span class="sidenav-mini-icon"> O </span>
                                <span class="sidenav-normal {{ (request()->is('admin/cours/overview')) ? ' font-semibold text-slate-200': 'opacity-7 ' }}"> Navbars <b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.courses.index') }}">
                                <span class="sidenav-mini-icon"> L </span>
                                <span class="sidenav-normal {{ (request()->is('admin/cours/courses')) ? 'font-semibold text-slate-200': 'opacity-7 ' }}"> Images <b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.courses.index') }}">
                                <span class="sidenav-mini-icon"> L </span>
                                <span class="sidenav-normal {{ (request()->is('admin/cours/courses')) ? 'font-semibold text-slate-200': 'opacity-7 ' }}"> Coordonnées <b class="caret"></b></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.tickets.index') }}" class="nav-link {{ (request()->is('admin/tickets*')) ? 'active' : '' }} ">
                    <div class="icon icon-shape bg-gray-200 icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-copy-04 text-success text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-3">Tickets</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.tickets.index') }}" class="nav-link {{ (request()->is('admin/tickets*')) ? 'active' : '' }} ">
                    <div class="icon icon-shape bg-gray-200 icon-sm text-center d-flex align-items-center justify-content-center">
                        <i class="ni ni-settings text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-3">Paramètres</span>
                </a>
            </li>
        </ul>
    </div>

</aside>
