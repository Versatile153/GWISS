@extends('superadmin.auth.layout')

@section('title', 'Choose a new password')

@section('content')
    <h1 class="font-display text-4xl font-semibold tracking-tight text-navy">Choose a new password</h1>
    <p class="mt-2 text-slate-600">Use at least 8 characters. You’ll sign in with it right after.</p>

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-lg border border-crimson/30 bg-crimson-50 px-4 py-3 text-sm text-crimson-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('superadmin.password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email address</label>
            <input type="email" name="email" id="email" value="{{ old('email', $email) }}" required autocomplete="username"
                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-navy focus:ring-4 focus:ring-navy/15">
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">New password</label>
            <div class="relative">
                <input type="password" name="password" id="password" required minlength="8" autofocus autocomplete="new-password"
                       class="w-full rounded-lg border border-slate-300 bg-white py-3 pl-4 pr-16 text-slate-900 outline-none transition focus:border-navy focus:ring-4 focus:ring-navy/15">
                <button type="button" data-toggle-password="password" aria-pressed="false"
                        class="absolute inset-y-0 right-0 rounded-r-lg px-4 text-sm font-semibold text-slate-500 hover:text-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-navy/15">Show</button>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Confirm new password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-navy focus:ring-4 focus:ring-navy/15">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-navy px-4 py-3.5 font-semibold text-white shadow-sm transition hover:bg-navy-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-navy/30 active:translate-y-px">
            Save new password
        </button>
    </form>
@endsection