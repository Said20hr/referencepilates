<div wire.loading
     x-data="{ show: true }"
     x-show="show"
     x-init="shown = true;setTimeout(() => show = false, 2000)"
     x-show.transition.out.opacity.duration.2000ms="shown"
     x-transition:leave.opacity.duration.2000ms
     class="fixed top-0 left-0 right-0 bottom-0 w-full h-screen z-50 overflow-hidden bg-white overflow-x-hidden flex
      items-center justify-center ">
    <div class="loader animate-swing duration-1000 transition-transform ease-linear rounded-full w-72 mb-4">
        <img src="{{asset('clients/assets/images/logo/Logo-blanc.svg')}}" alt="loader" class="mx-auto">
    </div>

</div>

