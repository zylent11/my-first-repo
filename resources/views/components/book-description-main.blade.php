<main class="flex-1">
    <div class="min-h-screen sm:px-4">
        <div class="max-w-6xl mx-auto">
            <a
                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 mb-4 sm:mb-6"
                href="{{ route( 'products.index' ) }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide lucide-arrow-left mr-2 h-4 w-4">
                    <path d="m12 19-7-7 7-7"></path>
                    <path d="M19 12H5"></path>
                </svg>
                Back to Books
            </a>
            <div class="grid md:grid-cols-2 gap-6 md:gap-12">
                <div>
                    <div
                        class="aspect-[3/4] bg-muted rounded-lg overflow-hidden mb-4 relative flex items-center justify-center">
                        <img
                            src="https://bgjnergfjhzcdtiaulpp.supabase.co/storage/v1/object/public/product-images/p0sbgkyzk2.jpg"
                            alt="How To Build A Godly Marriage" loading="lazy" decoding="async"
                            class="w-full h-full object-contain">
                    </div>
                </div>
                <div>
                    <div class="flex flex-wrap gap-2 mb-3 sm:mb-4"><span
                        class="inline-block px-2 sm:px-3 py-1 bg-accent/10 text-accent rounded-full text-xs sm:text-sm">{{ $book->category->name }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-4xl font-bold mb-2">{{ $book->title }}</h1>
                    <p class="text-base sm:text-xl text-muted-foreground mb-2">by {{ $book->author->name }}</p>
{{--                    <div--}}
{{--                        class="flex flex-wrap gap-x-4 sm:gap-x-6 gap-y-1 text-xs sm:text-sm text-muted-foreground mb-4 sm:mb-6">--}}
{{--                        <span>Publisher: Reformation Heritage Books</span><span>Cover: Paperback</span>--}}
{{--                    </div>--}}
                    <div class="mb-4 sm:mb-6">
                        <div class="space-y-2">

                            <div class="flex items-center gap-3">
                                <span class="text-2xl sm:text-4xl font-bold text-primary">₱304.50</span>
{{--                                <span class="text-sm text-muted-foreground">(Full: ₱725.00)</span></div>--}}
{{--                            <p class="text-xs text-purple-600 dark:text-purple-400">Pre-order until February 28,--}}
{{--                                2026</p>--}}
{{--                            <p class="text-xs text-green-600 dark:text-green-400 font-medium">Expected arrival: February--}}
{{--                                23, 2026</p>--}}
                            </div>
                        <p class="text-xs sm:text-sm text-muted-foreground mt-2">Pre-order available</p></div>
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex gap-2 sm:gap-3">
                            <button
                                class="inline-flex items-center justify-center whitespace-nowrap font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 h-11 rounded-md px-8 flex-1 gap-2 text-sm sm:text-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                     stroke-linejoin="round" class="lucide lucide-shopping-cart h-4 w-4 sm:h-5 sm:w-5">
                                    <circle cx="8" cy="21" r="1"></circle>
                                    <circle cx="19" cy="21" r="1"></circle>
                                    <path
                                        d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                                </svg>
                                Pre-order (42% DP)
                            </button>
                            <button
                                class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-11 rounded-md px-8 gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                     stroke-linejoin="round" class="lucide lucide-share2 h-4 w-4 sm:h-5 sm:w-5">
                                    <circle cx="18" cy="5" r="3"></circle>
                                    <circle cx="6" cy="12" r="3"></circle>
                                    <circle cx="18" cy="19" r="3"></circle>
                                    <line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line>
                                    <line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line>
                                </svg>
                            </button>
                        </div>
                        <div
                            class="p-4 sm:p-6 bg-amber-50 dark:bg-amber-950/20 rounded-lg border border-amber-200 dark:border-amber-800">
                            <h3 class="font-semibold text-amber-800 dark:text-amber-200 mb-2 flex items-center gap-2 text-sm sm:text-base">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                     stroke-linejoin="round" class="lucide lucide-bell h-4 w-4 sm:h-5 sm:w-5">
                                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                                </svg>
                                Get Notified When Available
                            </h3>
                            <p class="text-xs sm:text-sm text-amber-700 dark:text-amber-300 mb-3 sm:mb-4">Enter your
                                email and we'll let you know when this book is in stock.</p>
                            <form class="flex flex-col sm:flex-row gap-2"><input type="email"
                                                                                 class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm flex-1"
                                                                                 placeholder="Enter your email"
                                                                                 required="" value="">
                                <button
                                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 w-full sm:w-auto"
                                    type="submit">Notify Me
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="mt-8 sm:mt-12"><h2 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4">About This
                        Book</h2>
                        <div data-orientation="horizontal" role="none"
                             class="shrink-0 bg-border h-[1px] w-full mb-4 sm:mb-6"></div>
                        <div class="text-sm sm:text-base text-muted-foreground leading-relaxed"><p
                            class="mb-3 last:mb-0"><strong class="font-semibold text-foreground">Rediscover the Beauty
                            and Purpose of a Christ-Centered Union</strong></p><br>
                            <p class="mb-3 last:mb-0">Drawing on decades of pastoral and counseling experience, Joel and
                                Mary Beeke offer twelve clear, biblical principles that strengthen love, deepen
                                communication, and restore hope. Whether your marriage feels solid or strained, this
                                short guide will help you pursue God’s glory together and increase your joy in the
                                covenant you share.</p><br>
                            <p class="mb-3 last:mb-0"><strong class="font-semibold text-foreground">What You'll Find
                                Inside</strong></p>
                            <ul class="list-disc list-inside space-y-1 my-3">
                                <li>A short, practical guide for real marriages. 12 clear, biblical principles that
                                    couples can actually put into practice together.
                                </li>
                                <li>God-centered, not self-help. Marriage is a gospel-shaped calling, not a happiness
                                    project or personality fix.
                                </li>
                                <li>Designed to be read together. Brief chapters, discussion questions, and a tone
                                    suited for husbands and wives reading side by side.
                                </li>
                                <li>Addresses spiritual drift, not just crisis. Written to strengthen marriages in any
                                    state of health: vibrant, routine, strained, or breaking.
                                </li>
                                <li>Strong emphasis on shared spiritual life. Praying together, Scripture, worship, and
                                    spiritual conversation as the backbone of intimacy.
                                </li>
                                <li>Concrete counsel for everyday life. Covers communication, kindness, friendship,
                                    sexual intimacy, parenting as a team, and mutual duties.
                                </li>
                                <li>Rooted in historic Reformed wisdom. Draws from Scripture, Puritan theology, and
                                    decades of pastoral and counseling experience.
                                </li>
                                <li>Ideal for couples at any stage. Fitting for engaged couples, newlyweds, or long-time
                                    spouses.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-6 sm:mt-8 p-4 sm:p-6 bg-muted/30 rounded-lg border border-border"><h3
                        class="font-semibold mb-2 sm:mb-3 text-sm sm:text-base">Delivery Information</h3>
                        <ul class="space-y-1.5 sm:space-y-2 text-xs sm:text-sm text-muted-foreground">
                            <li>• <strong>Visayas:</strong> 1-3 days</li>
                            <li>• <strong>Luzon &amp; Mindanao:</strong> 3-7 days</li>
                            <li>• Payment via GCash or Maya</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-12 sm:mt-16"><h2 class="text-xl sm:text-2xl font-bold mb-6">You May Also Like</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div
                        class="group bg-card rounded-lg overflow-hidden border border-border hover:border-primary/30 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 flex flex-col relative h-full">
                        <div
                            class="absolute top-2 left-2 sm:top-3 sm:left-3 z-10 bg-amber-500 text-white px-1.5 py-0.5 sm:px-2 sm:py-1 rounded text-[10px] sm:text-xs font-medium">
                            Coming Soon
                        </div>
                        <a class="block " href="/essentials-of-reformed-systematic-theology">
                            <div class="aspect-[3/4] overflow-hidden bg-muted relative "><img
                                src="https://bgjnergfjhzcdtiaulpp.supabase.co/storage/v1/object/public/product-images/nsfx74t4y.jpg"
                                alt="Essentials of Reformed Systematic Theology" width="300" height="400" loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover  group-hover:scale-105 transition-transform duration-500">
                            </div>
                        </a>
                        <div class="p-2 sm:p-4 flex flex-col flex-1 "><a class="block flex-1"
                                                                         href="/essentials-of-reformed-systematic-theology">
                            <p class="text-[10px] sm:text-xs uppercase tracking-wider text-muted-foreground mb-0.5 sm:mb-1 line-clamp-1">
                                Theology</p>
                            <h3 class="font-light text-sm sm:text-base mb-0.5 sm:mb-1 line-clamp-2 overflow-hidden group-hover:text-primary transition-colors">
                                Essentials of Reformed Systematic Theology</h3>
                            <p class="text-[10px] sm:text-xs text-muted-foreground mb-2 sm:mb-3 truncate">Joel Beeke</p>
                        </a>
                            <div class="flex items-center justify-between mt-auto min-h-[2.5rem] sm:min-h-[3rem]">
                                <div class="flex flex-col justify-center"><span
                                    class="text-xs sm:text-sm font-medium text-foreground">₱3000.00</span></div>
                                <div class="flex gap-1 sm:gap-2">
                                    <button
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8"
                                        title="Notify me when available" type="button" aria-haspopup="dialog"
                                        aria-expanded="false" aria-controls="radix-:r3u:" data-state="closed">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-bell h-3 w-3 sm:h-4 sm:w-4">
                                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                                        </svg>
                                    </button>
                                    <button
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8"
                                        title="Pre-order">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-shopping-cart h-3 w-3 sm:h-4 sm:w-4">
                                            <circle cx="8" cy="21" r="1"></circle>
                                            <circle cx="19" cy="21" r="1"></circle>
                                            <path
                                                d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="group bg-card rounded-lg overflow-hidden border border-border hover:border-primary/30 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 flex flex-col relative h-full">
                        <a class="block " href="/meet-the-puritans">
                            <div class="aspect-[3/4] overflow-hidden bg-muted relative "><img
                                src="https://bgjnergfjhzcdtiaulpp.supabase.co/storage/v1/object/public/product-images/30hd3z5f2j8.webp"
                                alt="Meet The Puritans (2nd Edition)" width="300" height="400" loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover  group-hover:scale-105 transition-transform duration-500">
                            </div>
                        </a>
                        <div class="p-2 sm:p-4 flex flex-col flex-1 "><a class="block flex-1" href="/meet-the-puritans">
                            <p class="text-[10px] sm:text-xs uppercase tracking-wider text-muted-foreground mb-0.5 sm:mb-1 line-clamp-1">
                                Puritans</p>
                            <h3 class="font-light text-sm sm:text-base mb-0.5 sm:mb-1 line-clamp-2 overflow-hidden group-hover:text-primary transition-colors">
                                Meet The Puritans (2nd Edition)</h3>
                            <p class="text-[10px] sm:text-xs text-muted-foreground mb-2 sm:mb-3 truncate">Joel Beeke</p>
                        </a>
                            <div class="flex items-center justify-between mt-auto min-h-[2.5rem] sm:min-h-[3rem]">
                                <div class="flex flex-col justify-center"><span
                                    class="text-xs sm:text-sm font-medium text-foreground">₱3600.00</span></div>
                                <div class="flex gap-1 sm:gap-2">
                                    <button
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8"
                                        title="Add to Cart">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-shopping-cart h-3 w-3 sm:h-4 sm:w-4">
                                            <circle cx="8" cy="21" r="1"></circle>
                                            <circle cx="19" cy="21" r="1"></circle>
                                            <path
                                                d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="group bg-card rounded-lg overflow-hidden border border-border hover:border-primary/30 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 flex flex-col relative h-full">
                        <a class="block " href="/howtolead">
                            <div class="aspect-[3/4] overflow-hidden bg-muted relative "><img
                                src="https://bgjnergfjhzcdtiaulpp.supabase.co/storage/v1/object/public/product-images/x9kkw64w31a.jpg"
                                alt="How To Lead Your Family: A Guide for Men Wanting to Be More" width="300"
                                height="400" loading="lazy" decoding="async"
                                class="w-full h-full object-cover  group-hover:scale-105 transition-transform duration-500">
                            </div>
                        </a>
                        <div class="p-2 sm:p-4 flex flex-col flex-1 "><a class="block flex-1" href="/howtolead"><p
                            class="text-[10px] sm:text-xs uppercase tracking-wider text-muted-foreground mb-0.5 sm:mb-1 line-clamp-1">
                            Christian Living</p>
                            <h3 class="font-light text-sm sm:text-base mb-0.5 sm:mb-1 line-clamp-2 overflow-hidden group-hover:text-primary transition-colors">
                                How To Lead Your Family: A Guide for Men Wanting to Be More</h3>
                            <p class="text-[10px] sm:text-xs text-muted-foreground mb-2 sm:mb-3 truncate">Joel Beeke</p>
                        </a>
                            <div class="flex items-center justify-between mt-auto min-h-[2.5rem] sm:min-h-[3rem]">
                                <div class="flex flex-col justify-center">
                                    <div class="flex items-center gap-1.5"><span
                                        class="text-xs sm:text-sm font-medium text-primary">₱725.00</span><span
                                        class="text-[10px] sm:text-xs text-muted-foreground line-through">₱950.00</span>
                                    </div>
                                    <span class="text-[9px] sm:text-[10px] text-green-600 font-medium">Save 24%</span>
                                </div>
                                <div class="flex gap-1 sm:gap-2">
                                    <button
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8"
                                        title="Add to Cart">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-shopping-cart h-3 w-3 sm:h-4 sm:w-4">
                                            <circle cx="8" cy="21" r="1"></circle>
                                            <circle cx="19" cy="21" r="1"></circle>
                                            <path
                                                d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="group bg-card rounded-lg overflow-hidden border border-border hover:border-primary/30 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 flex flex-col relative h-full">
                        <div
                            class="absolute top-2 left-2 sm:top-3 sm:left-3 z-10 bg-amber-500 text-white px-1.5 py-0.5 sm:px-2 sm:py-1 rounded text-[10px] sm:text-xs font-medium">
                            Coming Soon
                        </div>
                        <a class="block " href="/family-worship-bible-guide">
                            <div class="aspect-[3/4] overflow-hidden bg-muted relative "><img
                                src="https://bgjnergfjhzcdtiaulpp.supabase.co/storage/v1/object/public/product-images/wugvhma8k7r.jpg"
                                alt="Family Worship Bible Guide" width="300" height="400" loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover  group-hover:scale-105 transition-transform duration-500">
                            </div>
                        </a>
                        <div class="p-2 sm:p-4 flex flex-col flex-1 "><a class="block flex-1"
                                                                         href="/family-worship-bible-guide"><p
                            class="text-[10px] sm:text-xs uppercase tracking-wider text-muted-foreground mb-0.5 sm:mb-1 line-clamp-1">
                            For the Family</p>
                            <h3 class="font-light text-sm sm:text-base mb-0.5 sm:mb-1 line-clamp-2 overflow-hidden group-hover:text-primary transition-colors">
                                Family Worship Bible Guide</h3>
                            <p class="text-[10px] sm:text-xs text-muted-foreground mb-2 sm:mb-3 truncate">Joel Beeke</p>
                        </a>
                            <div class="flex items-center justify-between mt-auto min-h-[2.5rem] sm:min-h-[3rem]">
                                <div class="flex flex-col justify-center"><span
                                    class="text-xs sm:text-sm font-medium text-foreground">₱1600.00</span></div>
                                <div class="flex gap-1 sm:gap-2">
                                    <button
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8"
                                        title="Notify me when available" type="button" aria-haspopup="dialog"
                                        aria-expanded="false" aria-controls="radix-:r41:" data-state="closed">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-bell h-3 w-3 sm:h-4 sm:w-4">
                                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                                        </svg>
                                    </button>
                                    <button
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-6 w-6 sm:h-8 sm:w-8"
                                        title="Pre-order">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-shopping-cart h-3 w-3 sm:h-4 sm:w-4">
                                            <circle cx="8" cy="21" r="1"></circle>
                                            <circle cx="19" cy="21" r="1"></circle>
                                            <path
                                                d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
