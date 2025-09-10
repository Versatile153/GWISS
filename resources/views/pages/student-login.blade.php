@extends('layouts.app')

@section('title', 'Student Login')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4 text-center">Student Portal Login</h2>
    @if (session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{ route('student.login') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="registration_number" class="block text-gray-700">Registration Number</label>
            <input type="text" name="registration_number" id="registration_number" class="w-full p-2 border rounded @error('registration_number') border-red-500 @enderror" required>
            @error('registration_number')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="password" class="block text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="w-full p-2 border rounded @error('password') border-red-500 @enderror" required>
            @error('password')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">Login</button>
    </form>
</div>
@endsection