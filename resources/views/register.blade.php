@extends('app')

@section('title', 'Register')

@section('content')
    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 backdrop-blur-sm p-8 shadow-2xl shadow-black/40">
        <div class="text-center">
            <div class="mx-auto h-12 w-12 rounded-xl bg-gradient-to-br from-fuchsia-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-fuchsia-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z" /></svg>
            </div>
            <h2 class="mt-4 text-2xl font-extrabold text-white tracking-tight">Create account</h2>
            <p class="mt-2 text-sm text-slate-400">Join us and start building your products.</p>
        </div>

        <form class="mt-8 space-y-5" action="{{route('auth.register')}}" method="POST">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Full name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                    </span>
                    <input id="name" name="name" type="text" required autofocus placeholder="John Doe"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800/60 border border-slate-700 focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/30 outline-none text-sm placeholder-slate-500 transition">
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">Email address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                    </span>
                    <input id="email" name="email" type="email" required placeholder="you@example.com"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800/60 border border-slate-700 focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/30 outline-none text-sm placeholder-slate-500 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl bg-slate-800/60 border border-slate-700 focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/30 outline-none text-sm placeholder-slate-500 transition">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1.5">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl bg-slate-800/60 border border-slate-700 focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/30 outline-none text-sm placeholder-slate-500 transition">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-fuchsia-600 to-indigo-500 hover:from-fuchsia-500 hover:to-indigo-400 text-white font-semibold shadow-xl shadow-fuchsia-500/30 transition">
                Create account
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-400">
            Already have an account?
            <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-medium transition">Sign in</a>
        </div>
    </div>
@endsection
