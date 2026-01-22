<header class="flex justify-center">
    <div class="flex items-center justify-center py-3 px-4 gap-2 flex-wrap max-w-6xl mx-auto">
        @foreach ($categories as $category)
            @php
                // Get the category from the query string
                $currentCategory = urldecode(request()->query('category', ''));

            @endphp
            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
               class="category-btn px-4 py-1.5 text-xs uppercase tracking-wider whitespace-nowrap transition-all duration-200 rounded-full  font-medium relative group
                      {{ ($currentCategory === $category->slug || ($currentCategory === '' . $category->slug && $category->slug !== 'all')) ? 'bg-blue-600 text-white' : 'bg-transparent text-black' }}"
               data-slug="{{ $category->slug }}">
                {{ $category->name }}
                <span class="{{ ($currentCategory === $category->slug || ($currentCategory === '' . $category->slug && $category->slug !== 'all')) ? '' : 'absolute left-0 bottom-0 w-0 h-0.5 bg-blue-500 group-hover:w-full transition-all duration-300' }}"></span>
            </a>
        @endforeach
    </div>
</header>
