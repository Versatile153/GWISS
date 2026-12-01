@extends('superadmin.layouts.app')

@section('title', 'Admissions')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
        <h2 class="text-lg font-semibold text-gray-800">Admission Applications</h2>
        <p class="text-sm text-gray-500 mt-1">Review and track all applications.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100 bg-gray-50">
                    <th class="px-6 py-4 font-medium">Reference</th>
                    <th class="px-6 py-4 font-medium">Applicant</th>
                    <th class="px-6 py-4 font-medium">Class</th>
                    <th class="px-6 py-4 font-medium">Status</th>
                    <th class="px-6 py-4 font-medium">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($applications as $app)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $app->reference }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $app->student_full_name }}</div>
                        <div class="text-xs text-gray-500">{{ $app->parent_email }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $app->class_label }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                            {{ $app->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $app->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">No applications found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($applications->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        {{ $applications->links() }}
    </div>
    @endif
</div>
@endsection