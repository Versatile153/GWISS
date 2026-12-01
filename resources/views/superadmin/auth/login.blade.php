@extends('superadmin.auth.layout')

@section('title', 'Sign in')

@section('content')
    <h1 class="font-display text-4xl font-semibold tracking-tight text-navy">Sign in</h1>
    <p class="mt-2 text-slate-600">Use your Super Admin account to continue.</p>

    @if (session('status'))
        <div role="status" class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-lg border border-crimson/30 bg-crimson-50 px-4 py-3 text-sm text-crimson-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('superadmin.login.submit') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-navy focus:ring-4 focus:ring-navy/15">
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                <a href="{{ route('superadmin.password.request') }}"
                   class="rounded text-sm font-semibold text-crimson hover:text-crimson-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-crimson/20">
                    Forgot password?
                </a>
            </div>
            <div class="relative">
                <input type="password" name="password" id="password" required autocomplete="current-password"
                       class="w-full rounded-lg border border-slate-300 bg-white py-3 pl-4 pr-16 text-slate-900 outline-none transition focus:border-navy focus:ring-4 focus:ring-navy/15">
                <button type="button" data-toggle-password="password" aria-pressed="false"
                        class="absolute inset-y-0 right-0 rounded-r-lg px-4 text-sm font-semibold text-slate-500 hover:text-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-navy/15">Show</button>
            </div>
        </div>

        <label class="flex items-center gap-2.5 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy/30">
            Keep me signed in on this device
        </label>

        <button type="submit"
                class="w-full rounded-lg bg-navy px-4 py-3.5 font-semibold text-white shadow-sm transition hover:bg-navy-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-navy/30 active:translate-y-px">
            Sign in
        </button>
    </form>
@endsection