@extends('layouts.app')

@section('title', 'Forgot Password — GWISS')
@section('meta_description', 'Reset your GWISS portal password.')

@push('styles')
<style>
.pw-wrap{ max-width:460px; margin: clamp(60px,10vw,100px) auto; padding: 0 16px; }
.pw-card{
  background:#fff; border-radius:20px; padding: clamp(28px,4vw,40px);
  border:1px solid rgba(10,31,68,.08);
  box-shadow: 0 24px 60px -20px rgba(10,31,68,.25);
}
.pw-card h1{
  font-family:'Cormorant Garamond',serif;
  font-size: clamp(1.6rem,3vw,2rem); margin-bottom:8px; color:#0A1F44; font-weight:700;
}
.pw-card p.sub{ color:#4A5568; margin-bottom:24px; font-size:.92rem; }
.pw-alert{ padding:12px 14px; border-radius:10px; margin-bottom:16px; font-size:.9rem; }
.pw-alert.ok{ background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; }
.pw-alert.bad{ background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
.pw-field{ display:flex; flex-direction:column; gap:6px; margin-bottom:18px; }
.pw-field label{
  font-size:.72rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase;
  color:#0A1F44;
}
.pw-field input{
  width:100%; padding:12px 14px; border-radius:10px;
  border:1.5px solid #e2e5ec; background:#fbfcfe;
  font-family:inherit; font-size:16px; color:#0A1F44;
  transition:border-color .2s, box-shadow .2s;
}
.pw-field input:focus{
  outline:none; border-color:#C9A227; background:#fff;
  box-shadow:0 0 0 4px rgba(201,162,39,.16);
}
.pw-btn{
  width:100%; padding:14px 26px; border-radius:999px;
  background:linear-gradient(135deg,#E8C766,#C9A227);
  color:#0A1F44; font-weight:800; font-size:.95rem;
  border:0; cursor:pointer; transition:transform .2s, box-shadow .2s;
  box-shadow:0 12px 32px -12px rgba(201,162,39,.55);
}
.pw-btn:hover{ transform:translateY(-2px); box-shadow:0 18px 40px -12px rgba(201,162,39,.8); }
.pw-foot{
  text-align:center; margin-top:18px; font-size:.85rem; color:#4A5568;
}
.pw-foot a{ color:#8B6B12; font-weight:700; text-decoration:none; }
.pw-foot a:hover{ color:#0A1F44; }
</style>
@endpush

@section('content')
<div class="pw-wrap">
  <div class="pw-card">
    <h1>Forgot Password?</h1>
    <p class="sub">Enter your email address and we'll send you a link to reset your password.</p>

    @if (session('status'))
      <div class="pw-alert ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
      <div class="pw-alert bad">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="pw-field">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com">
      </div>
      <button type="submit" class="pw-btn">Send Reset Link →</button>
    </form>

    <p class="pw-foot">
      <a href="{{ route('portal') }}">← Back to login</a>
    </p>
  </div>
</div>
@endsection