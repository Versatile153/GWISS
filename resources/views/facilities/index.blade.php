@extends('layouts.app')

@section('title', 'Facilities')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Our Facilities</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($facilities as $facility)
            <div class="bg-white p-6 rounded-lg shadow-md">
                @if ($facility->image_path)
                    <img src="{{ asset('storage/' . $facility->image_path) }}" alt="{{ $facility->name }}" class="w-full h-48 object-cover rounded mb-4">
                @endif
                <h3 class="text-xl font-semibold">{{ $facility->name }}</h3>
                <p class="text-gray-600">{{ $facility->description }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection