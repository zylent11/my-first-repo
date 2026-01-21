<x-layouts.app title="Login">

    <div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-br from-primary/10 via-background to-accent/5">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round" class="lucide lucide-book-open w-16 h-16 mx-auto mb-4
                     text-primary"><path d="M12 7v14"></path><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0
                      1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0
                       0-3 3 3 3 0 0 0-3-3z"></path>
                </svg>
                <h1 class="text-3xl font-bold mb-2">
                    Welcome Back
                </h1>
                <p class="text-[hsl(0,0%,45%)]">
                    Sign in to your account
                </p>
            </div>
            <div class="bg-card p-8 rounded-lg border border-border">
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed
                        peer-disabled:opacity-70" for="email">
                            Email
                        </label>
                        <input type="email" class="flex h-10 w-full rounded-md border border-input
                        bg-background px-3 py-2 text-base ring-offset-background file:border-0
                        file:bg-transparent file:text-sm file:font-medium file:text-foreground
                        placeholder:text-[hsl(0,0%,45%)] focus-visible:outline-none focus-visible:ring-2
                        focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed
                        disabled:opacity-50 md:text-sm" id="email" value="{{ old('email') }}" name="email">
                    </div>
                    <div>
                        <div class="flex justify-between items-center">
                            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed
                            peer-disabled:opacity-70" for="password">
                                Password
                            </label>
                            <button type="button" class="text-xs text-[hsl(0,0%,15%)] hover:underline">
                                Forgot password?
                            </button>
                        </div>
                        <div class="relative">
                            <input type="password" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-base
                            ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground
                            placeholder:text-[hsl(0,0%,45%)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring
                            focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm pr-10" id="password" value="" name="password">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-[hsl(0,0%,45%)] hover:text-foreground">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye h-4 w-4">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                    @if ($errors->any())
                        <div class="text-sm text-red-500 space-y-1">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-[hsl(0,0%,98%)] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-[hsl(0,0%,15%)] text-[hsl(0,0,98%)] hover:bg-[hsl(0,0%,15%)]/90 h-11 rounded-[calc(0.75rem-2px)]
 px-8 w-full" type="submit">
                        Sign In
                    </button>
                </form>
                <div class="mt-6 text-center">
                    <p class="text-sm text-[hsl(0,0%,45%)]">
                        Don't have an account?
                        <a class="text-[hsl(0,0%,15%)] hover:underline font-[600]" href="{{ route('register') }}">
                            Sign up
                        </a>
                    </p>
                </div>
            </div>
            <div class="text-center mt-6">
                <a class="text-sm text-[hsl(0,0%,45%)] hover:text-primary" href="/products">
                    ← Back to store
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
