<x-layouts.app title="Products">
    <x-navbar />
    <x-category-nav :categories="$categories" />

    <main>
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">

                @foreach($books as $book)
                        <div class="group bg-card rounded-lg overflow-hidden border border-border hover:border-primary/30 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 flex flex-col relative h-full">
                            <a href="{{ route('products.show', $book) }}" class="block">
                                <div class="aspect-[3/4] overflow-hidden bg-muted relative ">
                                    <img src="" class="w-full h-full object-cover  group-hover:scale-105 transition-transform duration-500">
                                </div>

                            </a>
                            <div class="p-2 sm:p-4 flex flex-col flex-1 ">
                                <a class="block flex-1" href="#">

                                    <p class="text-[10px] sm:text-xs uppercase tracking-[.5em] text-[hsl(0,0%,45%)] mb-0.5 sm:mb-1 line-clamp-1">
                                        {{ $book->category ? $book->category->name : 'No Category' }}
                                    </p>
                                    <h3 class="font-light text-sm sm:text-base mb-0.5 sm:mb-1 line-clamp-2 overflow-hidden group-hover:text-black transition-colors">{{$book->title}}</h3>
                                    <p class="text-[10px] sm:text-xs text-[hsl(0,0%,45%)] tracking-[.1em] mb-2 sm:mb-3 truncate">
                                        {{$book->author->name}}
                                    </p>
                                </a>
                                <div class="flex items-center justify-between mt-auto min-h-[2.5rem] sm:min-h-[3rem]">
                                    <div class="flex flex-col justify-center">
                                        <span class="text-xs sm:text-sm font-medium text-[hsl(0,0%,15%)]">
                                           ₱{{ $book->price }}
                                        </span>
                                    </div>
                                    <div class="flex gap-1 sm:gap-2">
                                        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-bell h-3 w-3 sm:h-4 sm:w-4">
                                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                                            </svg>
                                        </button>
                                        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8" title="Pre-order">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-shopping-cart h-3 w-3 sm:h-4 sm:w-4">
                                                <circle cx="8" cy="21" r="1"></circle>
                                                <circle cx="19" cy="21" r="1"></circle>
                                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                @endforeach
            </div>
        </div>
    </main>
{{--@foreach ($categories as $category)--}}
{{--    <button class="category-btn" data-slug="{{ $category->slug }}">--}}
{{--        {{ $category->name }}--}}
{{--    </button>--}}
{{--@endforeach--}}
{{--<div id="books">--}}
{{--    @foreach ($books as $book)--}}
{{--        <div>--}}
{{--            <h3>{{ $book->title }}</h3>--}}
{{--            <p>{{ $book->price }}</p>--}}
{{--        </div>--}}
{{--    @endforeach--}}
{{--</div>--}}
{{--    <script src="{{ asset('js/products.js') }}"></script>--}}
</x-layouts.app>
