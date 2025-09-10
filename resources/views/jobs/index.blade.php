@extends('layouts.app')

@section('title', 'Job Vacancies')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Job Vacancies</h2>
    @if ($jobs->isEmpty())
        <p class="text-gray-600">No vacancies available at the moment.</p>
    @else
        <div class="space-y-4">
            @foreach ($jobs as $job)
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold">{{ $job->title }}</h3>
                    <p class="text-gray-600">{{ $job->description }}</p>
                    <p class="text-gray-600">Qualifications: {{ $job->qualifications }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection