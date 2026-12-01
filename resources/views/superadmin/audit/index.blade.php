@extends('superadmin.layouts.app')

@section('title', 'Global Audit Trails')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">System Activity Log</h2>
            <p class="text-sm text-gray-500 mt-1">A complete, immutable record of all changes across the application.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100 bg-gray-50">
                    <th class="px-6 py-4 font-medium w-48">Timestamp</th>
                    <th class="px-6 py-4 font-medium">Actor</th>
                    <th class="px-6 py-4 font-medium">Event</th>
                    <th class="px-6 py-4 font-medium">Target Model</th>
                    <th class="px-6 py-4 font-medium w-1/3">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                        {{ $log->created_at->format('M d, Y') }}<br>
                        <span class="text-xs">{{ $log->created_at->format('H:i:s') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $log->causer ? $log->causer->name : 'System/Guest' }}</div>
                        @if($log->causer)
                            <div class="text-xs text-gray-500">{{ $log->causer->email }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold 
                            {{ $log->event == 'created' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $log->event == 'updated' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $log->event == 'deleted' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ strtoupper($log->event) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-medium text-gray-800">{{ class_basename($log->subject_type) }}</span>
                        <span class="text-xs text-gray-400 ml-1">#{{ $log->subject_id }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <details class="group cursor-pointer">
                            <summary class="text-sm font-medium text-blue-600 hover:text-blue-800 focus:outline-none">
                                View Payload
                            </summary>
                            <div class="mt-3 bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs font-mono overflow-x-auto">
                                @if($log->event === 'updated')
                                    <div class="mb-2 text-green-700">
                                        <strong class="text-gray-700 block mb-1">New Values:</strong>
                                        <pre class="whitespace-pre-wrap">{{ json_encode($log->properties['attributes'] ?? [], JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                    <div class="pt-2 border-t border-gray-200 text-red-700">
                                        <strong class="text-gray-700 block mb-1">Old Values:</strong>
                                        <pre class="whitespace-pre-wrap">{{ json_encode($log->properties['old'] ?? [], JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                @else
                                    <strong class="text-gray-700 block mb-1">Data:</strong>
                                    <pre class="whitespace-pre-wrap">{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</pre>
                                @endif
                            </div>
                        </details>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        No activity recorded yet. Try updating a user or application to see it appear here.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($logs->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection