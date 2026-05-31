<?php

use Livewire\Component;
use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Type;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

new class extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    #[Url(except: '')]
    public $category = '';

    #[Url(except: '')]
    public $sort_by = '';

    #[Url(except: [])]
    public $selectedTypes = [];

    #[Url(except: [])]
    public $selectedTags = [];

    public function updating($name)
    {
        $this->resetPage();
    }

    public function with()
    {
        $booksQuery = Book::query()->with(["category", "tags"]);

        if ($this->search) {
            $booksQuery->where('designation', 'like', '%' . $this->search . '%');
        }

        if ($this->category) {
            $booksQuery->whereHas("category", function ($query) {
                $query->where("name", $this->category);
            });
        }

        if (!empty($this->selectedTypes)) {
            $booksQuery->whereIn('type', $this->selectedTypes);
        }

        if (!empty($this->selectedTags)) {
            $booksQuery->whereHas('tags', function ($query) {
                $query->whereIn('tags.id', $this->selectedTags);
            });
        }

        $order = match ($this->sort_by) {
            "date" => "created_at",
            "prix" => "prix",
            "titre" => "designation",
            default => null,
        };

        if ($order) {
            $booksQuery->orderBy($order);
        }

        return [
            "books" => $booksQuery->paginate(5),
            "categories" => Category::all(),
            "tags" => Tag::all(),
            "types" => Type::all(),
        ];
    }
};
?>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Left content (Filters) -->
    <aside class="col-span-1">
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md space-y-8">
            <h4 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-4">{{ __('messages.filter_books') }}</h4>

            <!-- Search Input -->
            <div>
                <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search') }}</h5>
                <input type="text" wire:model.live.debounce.300ms="search" 
                    placeholder="{{ __('messages.search_placeholder') }}"
                    class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
            </div>

            <!-- Category Filter -->
            <div>
                <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.categories') }}</h5>
                <select wire:model.live="category"
                    class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                    <option value="">{{ __('messages.all') }}</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Type Filter -->
            <div>
                <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.type') }}</h5>
                <div class="space-y-2">
                    @foreach($types as $type)
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" wire:model.live="selectedTypes" value="{{ $type->name }}"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">{{ $type->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Tags Filter -->
            <div>
                <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.tags') }}</h5>
                <div class="space-y-2">
                    @foreach($tags as $tag)
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" wire:model.live="selectedTags" value="{{ $tag->id }}"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </aside>

    <!-- Right content (Book List) -->
    <div class="col-span-1 lg:col-span-3">
        <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
            <span class="text-gray-600">{{ $books->total() }} {{ __('messages.books_found') }}</span>
            <div class="flex items-center">
                <span class="text-gray-600 mr-2">{{ __('messages.sort_by') }}:</span>
                <select wire:model.live="sort_by"
                    class="bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
                    <option value="">{{ __('messages.none') }}</option>
                    <option value="date">{{ __('messages.date') }}</option>
                    <option value="prix">{{ __('messages.price') }}</option>
                    <option value="titre">{{ __('messages.title') }}</option>
                </select>
            </div>
        </div>

        <div class="space-y-6">
            @forelse ($books as $book)
                <!-- Single Book Item -->
                <div class="bg-white rounded-lg p-4 flex items-center justify-between border border-gray-200 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center">
                        <img src="{{ asset('covers/' . $book->cover) }}" alt="Book Cover"
                            class="w-20 h-auto object-cover rounded-md mr-4">
                        <div>
                            <a href="{{ route('book.show', $book->id) }}"
                                class="text-lg font-semibold text-gray-900 hover:text-blue-600">{{ $book->designation }}</a>
                            <ul class="flex flex-wrap gap-x-4 text-sm text-gray-500 mt-1">
                                <li>{{ $book->category->name ?? 'N/A' }}</li>
                                <li>{{ $book->type }}</li>
                                <li class="flex gap-1">
                                    @foreach($book->tags as $tag)
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded">{{ $tag->name }}</span>
                                    @endforeach
                                </li>
                                <li>{{ __('messages.by') }} {{ $book->auteur }}</li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-right">
                        <a href="{{ route('book.show', $book->id) }}"
                            class="text-blue-600 hover:underline">{{ __('messages.details') }}</a>
                        <span class="block text-lg font-semibold text-gray-900 mt-1">{{ $book->prix }} DH</span>
                    </div>
                </div>
            @empty
                <div class="w-full text-center py-12 bg-white rounded-lg border border-gray-200 shadow-sm">
                    <p class="text-gray-500">{{ __('messages.empty_results') }}</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $books->links() }}
        </div>
    </div>
</div>
