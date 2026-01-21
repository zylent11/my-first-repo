<nav class="flex items-center justify-between p-4 pl-16 pr-16  bg-[#F1E8D7] shadow-md">
    <!-- Logo -->
    <div class="flex items-center">
        <a href="/">
            <img src="{{asset('images/sheperdLogo.png')}}" alt="Logo" class="h-24" />
        </a>
    </div>

    <!-- Right Section: Sign-in, Search, Cart -->
    <div class="flex items-center space-x-6">
        <!-- Sign In Button -->
        @guest
            <a class="hidden md:flex items-center gap-1 text-xs uppercase tracking-wider
             hover:text-primary transition-colors" href="{{ route('login') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide lucide-user h-4 w-4"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                Sign In
            </a>
        @endguest

        @auth

            <a class="hidden md:flex items-center gap-1 text-xs uppercase tracking-wider
             hover:text-primary transition-colors" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide lucide-user h-4 w-4"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                Account
            </a>

            @if(auth()->user()->isAdmin())
                <a class="hidden md:flex items-center gap-1 text-xs uppercase tracking-wider
                 hover:text-primary transition-colors" href="/admin">
                    Admin
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                @csrf
                <button
                    type="submit"
                    class="flex items-center gap-1 text-xs uppercase tracking-wider
               hover:text-primary transition-colors"
                >
                    Logout
                </button>
            </form>
        @endauth

        <!-- Search Icon -->
        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 hover:bg-accent hover:text-accent-foreground h-9 w-9" aria-label="Search">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="lucide lucide-search h-5 w-5">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
        </button>

        <!-- Cart Icon -->
        @auth
            <a class="relative group" href="/cart">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide lucide-shopping-cart h-5 w-5 hover:text-primary transition-colors">
                    <circle cx="8" cy="21" r="1"></circle>
                    <circle cx="19" cy="21" r="1"></circle>
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                </svg>
                <span class="absolute -top-2 -right-2 bg-primary text-primary-foreground
                rounded-full w-5 h-5 flex items-center justify-center text-xs font-medium">
                    1
                </span>
            </a>
        @endauth
    </div>
</nav>
