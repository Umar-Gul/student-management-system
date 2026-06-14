<x-guest-layout>

```
<div class="w-full">
    <div class="text-center mb-8">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-lg">
            <i class="ti ti-school text-white text-3xl"></i>
        </div>

        <h1 class="text-3xl font-bold text-slate-900">
            Welcome Back
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Sign in to access your Student Management System
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Email Address
            </label>

            <x-text-input
                id="email"
                class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Enter your email"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Password
            </label>

            <x-text-input
                id="password"
                class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember -->
        <div class="flex items-center justify-between">
            <label class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    name="remember">

                <span class="ml-2 text-sm text-slate-600">
                    Remember me
                </span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                    Forgot Password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-sm transition">
            <i class="ti ti-login"></i>
            Login
        </button>

        <!-- Register -->
        <div class="text-center pt-2">
            <span class="text-sm text-slate-500">
                Don't have an account?
            </span>

            <a href="{{ route('register') }}"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 ml-1">
                Register
            </a>
        </div>
    </form>
</div>
```

</x-guest-layout>
