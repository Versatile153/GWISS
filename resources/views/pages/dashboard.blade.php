@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Welcome, {{ auth()->user()->name }}</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('student.profile') }}" class="bg-blue-100 p-6 rounded-lg shadow-md hover:bg-blue-200 text-center">
            <h3 class="text-xl font-semibold">Profile</h3>
            <p>View and update your profile information.</p>
        </a>
        <a href="{{ route('student.results') }}" class="bg-blue-100 p-6 rounded-lg shadow-md hover:bg-blue-200 text-center">
            <h3 class="text-xl font-semibold">Results</h3>
            <p>Check your academic results.</p>
        </a>
        <a href="{{ route('student.e-learning') }}" class="bg-blue-100 p-6 rounded-lg shadow-md hover:bg-blue-200 text-center">
            <h3 class="text-xl font-semibold">E-Learning</h3>
            <p>Access online learning resources.</p>
        </a>
    </div>
</div>
@endsection