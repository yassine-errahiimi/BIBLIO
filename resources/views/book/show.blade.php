@extends("layouts.app")
@section("title", __('messages.library') . ' - ' . __('messages.book_details'))
@section("content")
    <!-- Flash messages -->
    @if(session("success") || session("error"))
        <x-app.alert status="{{ session('success') ? 'success' : 'error'}}">
            {{session("success") ? session("success") : session("error")}}
        </x-app.alert>
    @endif

    <!-- Main Content -->
    <main class="py-12 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Left Content (Book Details) -->
                <div class="lg:col-span-2">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md">
                        <div class="md:flex items-start">
                            <div class="shrink-0 mr-6 mb-4 md:mb-0">
                                <img class="w-48 h-auto object-cover rounded-md shadow-lg mx-auto" src="{{ asset('covers/' . $book->cover) }}" alt="Book Cover">
                            </div>
                            <div class="grow">
                                <h3 class="text-3xl font-bold text-gray-900">{{ $book->designation }}</h3>
                                <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-2 text-gray-500">
                                    <li>{{ __('messages.by') }} {{ $book->auteur }}</li>
                                    <li class="list-disc list-inside">{{ $book->type }}</li>
                                </ul>
                                <div class="mt-6 border-t border-gray-200 pt-6">
                                    <h4 class="text-xl font-semibold text-gray-800">{{ __('messages.description') }}</h4>
                                    <p class="mt-4 text-gray-600 leading-relaxed">
                                        {{ $book->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Content (Book Overview) -->
                <aside class="col-span-1">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md">
                        <h4 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-4">{{ __('messages.book_overview') }}</h4>
                        <ul class="mt-4 space-y-3 text-gray-600">
                            <li class="flex justify-between"><span>{{ __('messages.creation_date') }}:</span> <span class="font-medium text-gray-900">{{ $book->created_at->format("d M Y") }}</span></li>
                            <li class="flex justify-between"><span>{{ __('messages.author') }}:</span> <span class="font-medium text-gray-900">{{ $book->auteur }}</span></li>
                            <li class="flex justify-between"><span>{{ __('messages.publisher') }}:</span> <span class="font-medium text-gray-900">{{ $book->editeur }}</span></li>
                            <li class="flex justify-between"><span>{{ __('messages.category') }}:</span> <span class="font-medium text-gray-900">{{ $book->categorie }}</span></li>
                            <li class="flex justify-between"><span>{{ __('messages.price') }}:</span> <span class="font-medium text-gray-900">${{ $book->prix }}</span></li>
                        </ul>
                        <div class="mt-6 space-y-3">
                            <a href="#" class="w-full flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                {{ __('messages.buy') }}
                            </a>
                            
                            <form action="{{ route('book.sendEmail', $book->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-colors duration-200">
                                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                     </svg>
                                     {{ __('messages.send_details') }}
                                 </button>
                            </form>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </main>
@endsection
