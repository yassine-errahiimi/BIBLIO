@extends('layouts.app')
@section('title', __('messages.edit_book'))
@section('content')

    <!-- Main Content -->
    <main class="py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-gray-900">{{ __('messages.edit_book') }}</h2>
            </div>
                <!-- Form -->
                <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-lg max-w-200 mx-auto">
                    <form class="space-y-6" action="{{ route('book.update', $book->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="designation" class="sr-only">{{ __('messages.designation') }}</label>
                                <input type="text" name="designation" id="designation" value="{{ $book->designation }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.designation') }}">
                                @error('designation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="type" class="sr-only">{{ __('messages.type') }}</label>
                                <input type="text" name="type" id="type" value="{{ $book->type }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.type') }}">
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="langue" class="sr-only">{{ __('messages.language') }}</label>
                                <input type="text" name="langue" id="langue" value="{{ $book->langue }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.language') }}">
                                @error('langue')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="editeur" class="sr-only">{{ __('messages.publisher') }}</label>
                                <input type="text" name="editeur" id="editeur" value="{{ $book->editeur }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.publisher') }}">
                                @error('editeur')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="auteur" class="sr-only">{{ __('messages.author') }}</label>
                                <input type="text" name="auteur" id="auteur" value="{{ $book->auteur }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.author') }}">
                                @error('auteur')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="prix" class="sr-only">{{ __('messages.price') }}</label>
                                <input type="text" name="prix" id="prix" value="{{ $book->prix }}" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.price') }}">
                                @error('prix')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="cover" class="sr-only">{{ __('messages.cover') }}</label>
                                <div class="flex items-center gap-4">
                                    <div id="cover-display" class="w-full px-4 py-2 rounded-md bg-gray-100 border-gray-300 focus-within:ring-2 focus-within:ring-blue-500 flex items-center justify-between">
                                        <span id="cover-label" class="text-gray-700">{{ __('messages.choose_cover') }}</span>
                                        <button type="button" data-file-trigger class="ml-4 inline-flex items-center px-3 py-2 border-gray-300 rounded-md bg-white text-sm text-gray-700 cursor-pointer">{{ __('messages.choose_file') }}</button>
                                    </div>
                                    <input type="file" name="cover" id="cover" class="sr-only">
                                </div>
                                @error('cover')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="categorie" class="sr-only">{{ __('messages.category') }}</label>
                                <input type="text" value="{{ $book->categorie }}" name="categorie" id="categorie" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.category') }}">
                                @error('categorie')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="description" class="sr-only">{{ __('messages.description') }}</label>
                            <textarea id="description" name="description" rows="8" class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="{{ __('messages.description') }} ...">{{ $book->description }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <button type="submit" class="px-6 py-3 cursor-pointer border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">{{ __('messages.update') }}</button>
                        </div>
                    </form>
                </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var coverInput = document.getElementById('cover');
            var coverLabel = document.getElementById('cover-label');
            document.querySelectorAll('[data-file-trigger]').forEach(function (el) {
                el.addEventListener('click', function () { coverInput.click(); });
            });
            coverInput.addEventListener('change', function () {
                if (coverInput.files && coverInput.files.length > 0) {
                    coverLabel.textContent = "{{ __('messages.cover_chosen') }}";
                } else {
                    coverLabel.textContent = "{{ __('messages.choose_cover') }}";
                }
            });
        });
    </script>
@endsection
