<div class="min-h-[80vh] flex items-center justify-center bg-neutral-50 px-4">
    <div class="w-full max-w-md bg-white border border-neutral-100 rounded-2xl p-8 shadow-xl">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-red-50 text-red-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243zM9.121 9.121l-2.879-2.879M11.25 12a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-neutral-900 tracking-tight">Barber<span class="text-red-600">Ku</span></h2>
            <p class="text-neutral-500 text-sm mt-1">Access the Barber Management System</p>
        </div>

        <!-- Form -->
        <form wire:submit="loginUser" class="space-y-6">
            @csrf

            <!-- Login field -->
            <div>
                <label for="login" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Username or Email</label>
                <input wire:model="login" type="text" id="login" required autocomplete="username"
                    class="w-full px-4 py-3 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 placeholder-neutral-400 font-medium text-sm transition-all duration-150 bg-neutral-50/50"
                    placeholder="Enter username or email">
                @error('login')
                    <p class="text-red-600 text-xs font-semibold mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Password field -->
            <div>
                <label for="password" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Password</label>
                <div class="relative">
                    <input wire:model="password" type="{{ $showPassword ? 'text' : 'password' }}" id="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 placeholder-neutral-400 font-medium text-sm transition-all duration-150 bg-neutral-50/50 pr-10"
                        placeholder="••••••••">
                    <button type="button" wire:click.prevent="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-neutral-600 focus:outline-none">
                        @if($showPassword)
                            <!-- Eye slash icon (hide password) -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                            </svg>
                        @else
                            <!-- Eye icon (show password) -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        @endif
                    </button>
                </div>
                @error('password')
                    <p class="text-red-600 text-xs font-semibold mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input wire:model="remember" type="checkbox" 
                        class="rounded border-neutral-300 text-red-600 focus:ring-red-500 w-4 h-4 cursor-pointer">
                    <span class="text-xs font-semibold text-neutral-600">Remember me</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" 
                    class="w-full py-3 px-4 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold text-sm transition-all duration-150 flex items-center justify-center gap-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    <span>Log In</span>
                    <svg wire:loading.remove class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    <!-- Loading Spinner -->
                    <svg wire:loading class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
