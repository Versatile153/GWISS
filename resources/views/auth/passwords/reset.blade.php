@extends('layouts.app')

@section('title', 'Reset Password — GWISS')
@section('meta_description', 'Set a new password for your GWISS portal account.')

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
.pw-alert.bad{ background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
.pw-field{ display:flex; flex-direction:column; gap:6px; margin-bottom:16px; }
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
.pw-foot{ text-align:center; margin-top:18px; font-size:.85rem; color:#4A5568; }
.pw-foot a{ color:#8B6B12; font-weight:700; text-decoration:none; }
.pw-foot a:hover{ color:#0A1F44; }
</style>
@endpush

@section('content')
<div class="pw-wrap">
  <div class="pw-card">
    <h1>Set New Password</h1>
    <p class="sub">Choose a strong password you'll remember.</p>

    @if ($errors->any())
      <div class="pw-alert bad">
        <ul style="margin:0 0 0 18px">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <div class="pw-field">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
      </div>

      <div class="pw-field">
        <label for="password">New Password</label>
        <input type="password" id="password" name="password" required autocomplete="new-password">
      </div>

      <div class="pw-field">
        <label for="password_confirmation">Confirm New Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
      </div>

      <button type="submit" class="pw-btn">Reset Password →</button>
    </form>

    <p class="pw-foot">
      <a href="{{ route('portal') }}">← Back to login</a>
    </p>
  </div>
</div>
@endsection