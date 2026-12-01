@extends('layouts.dashboard')

@section('title', 'My Profile')
@section('page_title', 'My Profile')
@section('page_sub', 'Manage your personal and professional information')

@section('content')
    <div style="display: grid; grid-template-columns: 1fr; gap: 20px; max-width: 900px;">

        @if (session('status'))
            <div class="alert ok" style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding: 14px 16px; border-radius: 12px; font-size: .9rem;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert bad" style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding: 14px 16px; border-radius: 12px; font-size: .9rem;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('staff.profile.update') }}" enctype="multipart/form-data">
            @csrf

            {{-- Profile Header Card --}}
            <div class="card" style="padding: 30px; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 16px; background: linear-gradient(135deg, var(--card) 0%, var(--bg-tint) 100%); margin-bottom: 20px;">
                <div style="position: relative;">
                    @if(optional(auth()->user()->staff)->profile_photo)
                        <img src="{{ asset('storage/' . auth()->user()->staff->profile_photo) }}" alt="Profile" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid var(--brand-gold); box-shadow: 0 4px 12px rgba(10,31,68,.15);">
                    @else
                        <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft)); color: var(--brand-gold-light); display: grid; place-items: center; font-family: var(--head); font-size: 2.8rem; font-weight: 700; border: 4px solid var(--brand-gold); box-shadow: 0 4px 12px rgba(10,31,68,.15);">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <label for="profile_photo" style="position: absolute; bottom: 0; right: 0; width: 36px; height: 36px; border-radius: 50%; background: var(--brand-gold); color: var(--brand-navy); display: grid; place-items: center; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,.2); transition: transform .2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        <svg class="i" style="font-size: 16px;"><use href="#i-edit"/></svg>
                        <input type="file" name="profile_photo" id="profile_photo" accept="image/*" style="display: none;">
                    </label>
                </div>
                <div>
                    <h2 style="font-family: var(--head); font-size: 1.8rem; color: var(--ink); margin-bottom: 4px;">{{ auth()->user()->name }}</h2>
                    <p style="color: var(--brand-gold-deep); font-weight: 600; font-size: .95rem; text-transform: uppercase; letter-spacing: .05em;">
                        {{ optional(auth()->user()->staff)->position ?? 'Staff Member' }}
                    </p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; margin-top: 8px;">
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: rgba(10,31,68,.05); color: var(--ink-soft); font-size: .8rem; font-weight: 600;">
                        ID: {{ optional(auth()->user()->staff)->staff_number ?? 'N/A' }}
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: rgba(10,31,68,.05); color: var(--ink-soft); font-size: .8rem; font-weight: 600;">
                        {{ optional(auth()->user()->staff)->department ?? 'No Department' }}
                    </span>
                </div>
            </div>

            {{-- Detailed Information Grid --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                
                {{-- Personal Info --}}
                <div class="card">
                    <div class="card-h">
                        <h2>Personal Information</h2>
                    </div>
                    <div class="card-b" style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        </div>
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Email Address</label>
                            <input type="email" value="{{ auth()->user()->email }}" disabled style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg-tint); color: var(--muted); cursor: not-allowed;">
                        </div>
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? optional(auth()->user()->staff)->phone) }}" placeholder="e.g. +234 800 000 0000" style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        </div>
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Gender</label>
                            <select name="gender" style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', optional(auth()->user()->staff)->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', optional(auth()->user()->staff)->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', optional(auth()->user()->staff)->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Professional Info --}}
                <div class="card">
                    <div class="card-h">
                        <h2>Professional Details</h2>
                    </div>
                    <div class="card-b" style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Qualification</label>
                            <input type="text" name="qualification" value="{{ old('qualification', optional(auth()->user()->staff)->qualification) }}" placeholder="e.g. B.Sc Mathematics, PGDE" style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        </div>
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Address</label>
                            <input type="text" name="address" value="{{ old('address', optional(auth()->user()->staff)->address) }}" placeholder="Residential address" style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        </div>
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Bio / Short Description</label>
                            <textarea name="bio" rows="3" placeholder="Tell us a bit about yourself" style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink); font-family: inherit; resize: vertical;">{{ old('bio', optional(auth()->user()->staff)->bio) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Emergency Contact --}}
                <div class="card" style="grid-column: 1 / -1;">
                    <div class="card-h">
                        <h2>Emergency Contact</h2>
                    </div>
                    <div class="card-b" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Contact Name</label>
                            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', optional(auth()->user()->staff)->emergency_contact_name) }}" placeholder="e.g. Jane Doe" style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        </div>
                        <div>
                            <label style="display: block; font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 4px;">Contact Phone</label>
                            <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', optional(auth()->user()->staff)->emergency_contact_phone) }}" placeholder="e.g. +234 800 000 0000" style="width: 100%; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        </div>
                    </div>
                </div>

                {{-- Additional Images --}}
                <div class="card" style="grid-column: 1 / -1;">
                    <div class="card-h">
                        <h2>Additional Photos (Up to 3)</h2>
                    </div>
                    <div class="card-b">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                            @php
                                $images = [
                                    'image_1' => optional(auth()->user()->staff)->image_1,
                                    'image_2' => optional(auth()->user()->staff)->image_2,
                                    'image_3' => optional(auth()->user()->staff)->image_3,
                                ];
                            @endphp
                            @foreach($images as $field => $existing)
                                <div style="position: relative; border: 2px dashed var(--line); border-radius: 12px; padding: 12px; text-align: center; background: var(--bg-tint); min-height: 160px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;">
                                    @if($existing)
                                        <img src="{{ asset('storage/' . $existing) }}" alt="Photo" style="width: 100%; max-height: 120px; object-fit: cover; border-radius: 8px;">
                                        <label for="{{ $field }}" style="font-size: .75rem; font-weight: 600; color: var(--brand-gold-deep); cursor: pointer; text-decoration: underline;">Replace</label>
                                    @else
                                        <svg class="i" style="width: 32px; height: 32px; color: var(--muted); opacity: .5;"><use href="#i-plus"/></svg>
                                        <label for="{{ $field }}" style="font-size: .75rem; font-weight: 600; color: var(--brand-gold-deep); cursor: pointer;">Upload Photo</label>
                                    @endif
                                    <input type="file" name="{{ $field }}" id="{{ $field }}" accept="image/*" style="display: none;">
                                    <p style="font-size: .68rem; color: var(--muted); margin: 0;">JPG, PNG or WEBP (max 2MB)</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            {{-- Submit Button --}}
            <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                <button type="submit" class="btn btn-gold" style="min-width: 200px;">Save Changes</button>
            </div>

        </form>
    </div>
@endsection