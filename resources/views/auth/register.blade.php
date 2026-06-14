```blade
<x-guest-layout>

<div class="w-full max-w-md mx-auto">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <div class="w-16 h-16 mx-auto bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
            <i class="ti ti-user-plus text-white text-3xl"></i>
        </div>

        <h1 class="mt-5 text-3xl font-bold text-slate-900">
            Create Account
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Join the Student Management System
        </p>
    </div>

    {{-- Card --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8">

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name"
                       class="block text-sm font-semibold text-slate-700 mb-2">
                    Full Name
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Enter your full name"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition"
                >

                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            {{-- Email --}}
            <div>
                <label for="email"
                       class="block text-sm font-semibold text-slate-700 mb-2">
                    Email Address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="Enter your email"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition"
                >

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
                <label for="password"
                       class="block text-sm font-semibold text-slate-700 mb-2">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Create a password"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition"
                >

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation"
                       class="block text-sm font-semibold text-slate-700 mb-2">
                    Confirm Password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirm your password"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition"
                >

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- Submit --}}
            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-sm transition">
                Create Account
            </button>

            {{-- Login --}}
            <div class="text-center pt-2">
                <a href="{{ route('login') }}"
                   class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
                    Already have an account? Sign In
                </a>
            </div>

        </form>

    </div>

</div>

</x-guest-layout>
