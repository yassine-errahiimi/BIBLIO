<header class="bg-white border-b border-gray-200 shadow-sm">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <div class="shrink-0">
                    <a href="{{ route("index") }}" class="text-gray-800 font-bold text-xl">{{ __('messages.library') }}</a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <x-app.nav-link
                            :href="route('index')"
                            :active="request()->routeIs('index')"
                        >
                            {{ __('messages.home') }}
                        </x-app.nav-link>
                        <x-app.nav-link
                            :href="route('book.index')"
                            :active="request()->routeIs('book.*')"
                        >
                            {{ __('messages.books') }}
                        </x-app.nav-link>
                        <x-app.nav-link
                            :href="route('books')"
                            :active="request()->routeIs('books')"
                        >
                            {{ __('messages.search') }}
                        </x-app.nav-link>
                        <x-app.nav-link
                            :href="route('about')"
                            :active="request()->routeIs('about')"
                        >
                            {{ __('messages.about') }}
                        </x-app.nav-link>
                        <x-app.nav-link
                            :href="route('contact')"
                            :active="request()->routeIs('contact')"
                        >
                            {{ __('messages.contact') }}
                        </x-app.nav-link>
                        <form action="{{ route('language.switch') }}" method="POST" id="language-form">
                            @csrf
                            <select name="locale" id="choix" onchange="this.form.submit()" class="bg-gray-50 border border-gray-300 rounded-md text-gray-800 text-sm px-2 py-1.5 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                                <option value="fr" {{ app()->getLocale() === 'fr' ? 'selected' : '' }}>Français</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            @auth
                @include("layouts.navigation")
            @else
                <div class="hidden md:block">
                    <div class="ml-4 flex items-center md:ml-6">
                        <a href="{{ route('register') }}" class="text-gray-600 hover:bg-gray-100 font-medium rounded-md text-sm px-3 py-2">{{ __('messages.register') }}</a>
                        <a href="{{ route('login') }}" class="ml-3 text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-md text-sm px-3 py-2">{{ __('messages.login') }}</a>
                    </div>
                </div>
            @endauth
        </div>
    </nav>
</header>
