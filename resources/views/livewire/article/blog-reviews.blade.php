<div class="tube-card p-6">
    <h3 class="text-lg font-semibold pt-4 text-gray-800">Ecrire un commentaire</h3>

    <section class="w-full pt-4 pb-10">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col items-center md:flex-row">

                <div class="w-full md:mt-0">
                    <div class="relative z-10 h-auto p-4 overflow-hidden bg-gray-50 border rounded-md">
                        @auth
                                <form wire:submit="rate()">
                                    <div class="block px-1 py-2">
                                        <div class="flex items-center justify-between">
                                            <div  class="flex items-center">
                                                <img src="{{asset('clients/')}}/assets/images/avatars/avatar-4.jpg" alt="" class="rounded-full shadow w-12 h-12">
                                                <h4 class="text-base ml-2 font-semibold"> {{ auth()->user()->name }}</h4>
                                            </div>
                                            <div class=" rate pr-3">
                                                <label for="star1">
                                                    <input hidden wire:model.live="rate" type="radio" id="star1" name="rate" value="1" />
                                                    <svg class="cursor-pointer block w-6 h-6 @if($rate >= 1 ) text-yellow-300 @else text-gray-500 @endif " fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                                </label>
                                                <label for="star2">
                                                    <input hidden wire:model.live="rate" type="radio" id="star2" name="rate" value="2" />
                                                    <svg class="cursor-pointer block w-6 h-6 @if($rate >= 2 ) text-yellow-300 @else text-gray-500 @endif " fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                                </label>
                                                <label for="star3">
                                                    <input hidden wire:model.live="rate" type="radio" id="star3" name="rate" value="3" />
                                                    <svg class="cursor-pointer block w-6 h-6 @if($rate >= 3 ) text-yellow-300 @else text-gray-500 @endif " fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                                </label>
                                                <label for="star4">
                                                    <input hidden wire:model.live="rate" type="radio" id="star4" name="rate" value="4" />
                                                    <svg class="cursor-pointer block w-6 h-6 @if($rate >= 4 ) text-yellow-300 @else text-gray-500 @endif " fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                                </label>
                                                <label for="star5">
                                                    <input hidden wire:model.live="rate" type="radio" id="star5" name="rate" value="5" />
                                                    <svg class="cursor-pointer block w-6 h-6 @if($rate >= 5 ) text-yellow-300 @else text-gray-500 @endif " fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                                </label>
                                            </div>  
                                        </div>
                                        @if (session()->has('message'))
                                            <p class="text-md mt-2 text-green-500 border rounded-md bg-green-200 p-2 font-semibold md:pr-16">
                                                {{ session('message') }}
                                            </p>
                                        @endif

                                        <div class="my-5">
                                            @error('review')
                                                <p class="mt-1 text-red-500">{{ $message }}</p>
                                            @enderror
                                            <textarea wire:model.live.blur="review" name="description" class="block w-full px-4 py-3 rounded-md border border-gray-200" placeholder="commentaire.."></textarea>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <button type="submit" class="px-3 py-2 font-medium text-white bg-blue-600 rounded-lg">Ajouter</button>
                                    </div>
                                </form>
                        @else
                            <div>
                                <div class="mb-8 text-center text-gray-600">
                                Vous devez vous connecter pour pouvoir évaluer ce video !
                                </div>
                                <a href="/register"
                                    class="block px-5 py-2 mx-auto font-medium text-center text-gray-600 bg-white border rounded-lg shadow-sm focus:outline-none hover:bg-gray-100" 
                                >Se connecter</a>
                            </div>
                        @endauth
                    </div>
                </div>
    
            </div>
        </div>
    </section>
     <!-- Comments-->
     @if(count($reviews) >= 1)
        <hr>
        <h3 class="text-lg font-semibold pt-4 text-gray-800"> Comments ( {{count($reviews)}} )</h3>
           @foreach ($reviews as $review)            
                   <div class="space-y-4 my-5">
                       <div class="bg-gray-50 border flex gap-x-4 p-4 relative rounded-md">
                           <img src="{{asset('clients/')}}/assets/images/avatars/avatar-4.jpg" alt="" class="rounded-full shadow w-12 h-12">
                           <div class="flex justify-center items-center absolute right-5 top-6 space-x-1 text-yellow-500">
                                @for($i=1; $i<=5; $i++)      
                                   @if ($i <= $review->rate)                           
                                   <ion-icon name="star" role="img" class="md hydrated" aria-label="star"></ion-icon>
                                   @else
                                   <ion-icon name="star-outline"></ion-icon>
                                   @endif
                               @endfor
                               <!-- <ion-icon name="star" role="img" class="md hydrated" aria-label="star"></ion-icon>
                               <ion-icon name="star" role="img" class="md hydrated" aria-label="star"></ion-icon>
                               <ion-icon name="star" role="img" class="md hydrated" aria-label="star"></ion-icon> -->
                           </div>
                           <div>
                               <h4 class="text-base m-0 font-semibold"> {{ $review->user->name }}</h4>
                               <span class="text-gray-700 text-sm">{{$review->created_at ? $review->created_at->format('jS F Y') : '-' }} </span>
                               <p class="mt-3 md:ml-0 text-black font-semibold -ml-16">
                                   {{ $review->review }}
                               </p>
                               @auth
                                   @if(auth()->user()->id == $review->user_id || auth()->user()->role->name == 'admin' )
                                       <a wire:click.prevent="delete({{ $review->id }})"><span class="text-sm text-red-500 font-bold cursor-pointer">Supprimer</span></a>
                                   @endif
                               @endauth
                           </div>
                       </div>
                   </div>
           @endforeach
                @if($reviews->count() < $reviewsCount)
                    <div class="flex justify-center mt-9">
                       <a wire:click="load" class="bg-gray-50 border hover:bg-gray-100 px-4 py-1.5 rounded-full text-sm">Plus de Commentaires ..</a>
                   </div>
                @endif
   @else
                   <div class="flex col-span-1">
                       <div class="relative px-4 mb-16 leading-6 text-left">
                           <div class="box-border text-lg font-medium text-gray-600">
                           Aucun commentaire pour l'instant
                           </div>
                       </div>
                   </div>
   @endif
      
</div>