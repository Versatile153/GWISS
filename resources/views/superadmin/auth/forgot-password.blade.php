@extends('superadmin.auth.layout')

@section('title', 'Forgot password')

@section('content')
    <a href="{{ route('superadmin.login') }}" class="inline-flex items-center gap-1.5 rounded text-sm font-semibold text-slate-500 hover:text-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-navy/15">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Back to sign in
    </a>

    <h1 class="mt-6 font-display text-4xl font-semibold tracking-tight text-navy">Reset your password</h1>
    <p class="mt-2 text-slate-600">Enter your admin email and we’ll send you a link to choose a new password.</p>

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

    <form method="POST" action="{{ route('superadmin.password.email') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-navy focus:ring-4 focus:ring-navy/15">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-crimson px-4 py-3.5 font-semibold text-white shadow-sm transition hover:bg-crimson-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-crimson/30 active:translate-y-px">
            Send reset link
        </button>
    </form>
@endsection