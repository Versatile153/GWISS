@extends('layouts.app')

@section('title', 'Curriculum')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Our Curriculum</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach ($curriculums as $curriculum)
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold">{{ $curriculum->stage }}</h3>
                <p class="text-gray-600">Subject: {{ $curriculum->subject }}</p>
                <p class="text-gray-600">Theory: {{ $curriculum->theory_percentage }}% | Practical: {{ $curriculum->practical_percentage }}%</p>
                <p class="text-gray-600 mt-2">{{ $curriculum->description }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection