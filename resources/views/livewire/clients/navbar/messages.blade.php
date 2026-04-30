<div>
    {{-- <button wire:click='markMessagesRead'
        class="py-4 px-1 relative border-2 border-transparent text-gray-800 rounded-full hover:text-gray-400 focus:outline-none focus:text-gray-500 transition duration-150 ease-in-out"
        aria-label="Cart">
        <svg class="h-9 w-9" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            viewBox="0 0 24 24" stroke="currentColor">
            <path
                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z">
            </path>
        </svg>
        <span class="absolute inset-0 object-right-top -mr-6">
            <div
                class="inline-flex items-center px-1.5 py-0.5 border-2 border-white rounded-full text-xs font-semibold leading-4 bg-red-500 text-white">
                {{ auth()->user()->unreadNotifications->count() }}
            </div>
        </span>
    </button> --}}


    <div wire:click='markMessagesRead' class="relative" x-data="{ isOpen: false}">
        <button @click="isOpen = !isOpen" @keydown.escape="isOpen = false" class="flex items-center cursor-pointer">
            <svg class="h-9 w-9" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                viewBox="0 0 24 24" stroke="currentColor">
                <path
                    d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z">
                </path>
            </svg>
            <span class="absolute inset-0 object-right-top -mr-6">
                @if (auth()->user()->unreadNotifications->count()>0)
                <div
                    class="inline-flex items-center px-1.5 py-0.5 border-2 border-white rounded-full text-xs font-semibold leading-4 bg-red-500 text-white">
                    {{ auth()->user()->unreadNotifications->count() }}
                </div>
                @endif
            </span>
        </button>
        @if($messages->count()>0)
        <ul x-show="isOpen" @click.away="isOpen = false"
            class="absolute font-normal bg-white shadow rounded w-48 border mt-2 py-1 right-0 z-20 overflow-auto max-h-64">
            @foreach ($messages as $message)
            <li>
                <a href="#" class="flex items-center px-3 py-3 hover:bg-gray-200">
                    <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                        height="24" class="text-gray-600">
                        <path
                            d="M12 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-2a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm9 11a1 1 0 0 1-2 0v-2a3 3 0 0 0-3-3H8a3 3 0 0 0-3 3v2a1 1 0 0 1-2 0v-2a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v2z"
                            class="heroicon-ui"></path>
                    </svg>
                    <span class="ml-2">Account</span>
                </a>
                <p class="px-3 text-xs text-gray-500">{{$message->created_at->diffForHumans()}}</p>
            </li>
            @endforeach
        </ul>
        @endif
    </div>

    {{-- @if(auth()->user()->unreadNotifications->count() > 0)
    <span wire:click='markMessagesRead' class="text-base tracking-tighter text-yellow-500 cursor-pointer">
        <x-svg.bell class="h-5 -mr-1 align-text-top animate-swing origin-top" />
        <sup>{{ auth()->user()->unreadNotifications->count() }}</sup>
    </span>
    @endif --}}
    {{-- <a href="#" class="header_widgets">
        <ion-icon name="notifications-outline" class="is-icon">
        </ion-icon>
        <span> @if (auth()->user()->unreadNotifications->count() > 0) {{auth()->user()->unreadNotifications->count()}}
            @endif
        </span>
    </a> --}}

    {{-- <div uk-drop="mode: click" class="header_dropdown">
        <div class="drop_headline">
            <h4>{{__('Messages')}} </h4>
            <div class="btn_action">
                <a href="#">
                    <ion-icon wire:click='deleteMessages' name="settings-outline"
                        uk-tooltip="title: Message settings ; pos: left">
                    </ion-icon>
                </a>
                <a href="#">
                    <ion-icon wire:click='markMessagesRead' name="checkbox-outline"
                        uk-tooltip="title: Mark as read all ; pos: left">
                    </ion-icon>
                </a>
            </div>
        </div>
        <ul class="dropdown_scrollbar" data-simplebar>
            @foreach(auth()->user()->notifications as $notification)
            <li>
                <a href="#">
                    <div class="drop_avatar"> <img src="{{asset('clients')}}/assets/images/avatars/avatar-1.jpg" alt="">
                    </div>
                    <div class="drop_content">
                        <strong> John menathon </strong> <span class="time">
                            {{$notification->updated_at->diffForHumans()}}</span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                    </div>
                </a>
            </li>
            @endforeach
            <li>
                <a href="#">
                    <div class="drop_avatar"> <img src="{{asset('clients/')}}/assets/images/avatars/avatar-2.jpg"
                            alt="">
                    </div>
                    <div class="drop_content">
                        <strong> Zara Ali </strong> <span class="time">12:43 PM</span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                    </div>
                </a>
            </li>
            <li>
                <a href="#">
                    <div class="drop_avatar"> <img src="{{asset('clients/')}}/assets/images/avatars/avatar-3.jpg"
                            alt="">
                    </div>
                    <div class="drop_content">
                        <strong> Mohamed Ali </strong> <span class="time"> Wed</span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                    </div>
                </a>
            </li>
            <li>
                <a href="#">
                    <div class="drop_avatar"> <img src="{{asset('clients/')}}/assets/images/avatars/avatar-1.jpg"
                            alt="">
                    </div>
                    <div class="drop_content">
                        <strong> John menathon </strong> <span class="time"> Sun </span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                    </div>
                </a>
            </li>
            <li>
                <a href="#">
                    <div class="drop_avatar"> <img src="{{asset('clients/')}}/assets/images/avatars/avatar-2.jpg"
                            alt="">
                    </div>
                    <div class="drop_content">
                        <strong> Zara Ali </strong> <span class="time"> Fri </span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                    </div>
                </a>
            </li>
            <li>
                <a href="#">
                    <div class="drop_avatar"> <img src="{{asset('clients/')}}/assets/images/avatars/avatar-3.jpg"
                            alt="">
                    </div>
                    <div class="drop_content">
                        <strong> Mohamed Ali </strong> <span class="time">1 Week ago</span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                    </div>
                </a>
            </li>
        </ul>
        <a href="#" class="see-all">{{__('Voir Tous')}}</a>

    </div> --}}
</div>