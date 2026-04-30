<x-layouts.client>
    <div class="container-fluid px-16 pt-24 pb-40 bg-gradient-to-b from-violet-50 md:from-violet-50">
        <div class="lg:flex lg:space-x-4 lg:-mx-4">

                    <div class="lg:w-9/12 lg:space-y-6">

                        <div class="tube-card">

                            <div class="h-44 mb-4 md:h-72 overflow-hidden relative rounded-t-lg w-full">
                                <img src="{{asset('storage/'.$blog->image)}}" alt="{{$blog->title}}" class="w-full h-full absolute inset-0 object-cover">
                            </div>

                            <div class="md:p-6 p-4">
                              <div class="flex items-start justify-between">
                                  <h1 class="lg:text-2xl text-xl font-semibold mb-6"> {{$blog->title}}</h1>
                                  @if($blog->category)
                                      <span class="text-sm mx-2 p-1 rounded-md bg-purple-800 text-white">{{$blog->category->name}}</span>
                                  @endif
                              </div>
                                <div class="flex items-center space-x-3 my-3 pb-4 border-b">
                                    <img src="{{asset('clients')}}/assets/images/avatars/avatar-2.jpg" alt="" class="w-10 rounded-full">
                                    <div>
                                        <div class="text-xs"> Publié en  {{$blog->created_at ? $blog->created_at->format('jS F Y') : '-' }}</div>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <p>
                                    {{$blog->excerpt}}
                                    </p>
                                    <h3 class="text-xl font-semibold pt-2"> Description</h3>
                                    <hr>
                                    <p>
                                    {!! $blog->body !!}
                                    </p>
                                </div>


                                <div class="relative">
                                    <a href="#" class="mt-3 inline-flex items-center space-x-3">
                                        <ion-icon name="share-social-outline" class="p-2 rounded-md text-lg bg-gray-200"></ion-icon>
                                        <div> intéressant?  <span class="text-blue-600">  Partager </span> </div>
                                     </a>

                                    <div class="bg-white w-96 shadow-md hidden mx-auto p-2 mt-12 rounded-md text-gray-500 border"
                                       uk-drop="mode: hover;pos: right-center;animation: uk-animation-slide-right-small; offset:15">

                                       <div class="grid grid-flow-col text-sm w-full">
                                        <a href="#" class="p-2 text-center hover:bg-gray-100 rounded-md text-sm space-y-1"> <ion-icon name="logo-facebook" class="text-4xl"></ion-icon> <div> Facebook </div> </a>
                                       </div>
                                    </div>

                                </div>



                            </div>

                        </div>

                        <!-- related articles -->
                        @if($lies->count() > 0)
                        <div class="tube-card md:p-6 p-3 relative">
                            <h1 class="block text-xl font-semibold"> Articles Liés</h1>
                            <div class="relative" uk-slider="finite: true">
                                <div class="uk-slider-container px-1 py-3">
                                    <ul class="uk-slider-items uk-child-width-1-3@m uk-child-width-1-2@s uk-child-width-1-2 uk-grid-small uk-grid">
                                        @foreach($lies as $recent)
                                        <li>
                                          <div>
                                              <a href="{{route('dashboard.blog.read',$recent->id)}}" class="w-full md:h-32 h-28 overflow-hidden rounded-lg relative block">
                                                  <img src="{{asset('storage/'.$recent->image)}}" alt="" class="w-full h-full absolute inset-0 object-cover">
                                              </a>
                                              <div class="pt-3">
                                                  <a href="{{route('dashboard.blog.read',$recent->id)}}" class="font-semibold line-clamp-2"> {{$recent->title}}</a>
                                                  <div class="pt-2">
                                                      <div class="flex space-x-2 items-center text-xs">
                                                          <div> {{$recent->created_at ? $recent->created_at->format('jS F Y') : '-' }}</div>
                                                          <div class="md:block hidden">·</div>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                    <a class="absolute bg-white top-16 flex items-center justify-center p-2 -left-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white" href="#" uk-slider-item="previous">  <ion-icon name="chevron-back-outline"></ion-icon> </a>
                                    <a class="absolute bg-white top-16 flex items-center justify-center p-2 -right-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white" href="#" uk-slider-item="next"> <ion-icon name="chevron-forward-outline"></ion-icon></a>
                                </div>
                            </div>
                        </div>
                        @endif




                    </div>


                    <!--  Sidebar  -->
                    <div class="lg:w-80 w-full">

                        <div class="space-y-5" uk-sticky="offset:22; bottom:true ; top:30 ; animation: uk-animation-slide-top-small">

                            <div class="tube-card p-6">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="text-lg -mb-0.5 font-semibold"> Publié récemment </h4>
                                    </div>
                                    <a href="#" class="text-blue-600"> <ion-icon name="refresh" class="-mt-0.5 -mr-2 hover:bg-gray-100 p-1.5 rounded-full text-lg md hydrated" role="img" aria-label="refresh"></ion-icon> </a>
                                </div>
                                <ul>
                                    @foreach($recents as $article)
                                    <li>
                                        <a href="{{route('dashboard.blog.read',$article->id)}}" class="hover:bg-gray-50 rounded-md p-2 -mx-2 block">
                                            <h3 class="font-medium line-clamp-2">   {{$article->title}}</h3>
                                            <div class="flex items-center my-auto text-xs space-x-1.5 mt-1.5">
                                              <div> {{$article->created_at ? $article->created_at->format('jS F Y') : '-' }}</div>
                                           </div>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                                <a href="{{route('dashboard.blogs.index')}}" class="hover:bg-gray-100 -mb-2 mt-0.5 h-8 flex items-center justify-center rounded-md text-blue-400 text-sm">
                                    Voir tout
                                </a>
                            </div>


                        </div>

                    </div>


                </div>
    </div>
</x-layouts.client>
