@extends('layouts.app')

@section('title', 'Admission Application')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4 text-center">Admission Application</h2>
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    <form action="{{ route('admissions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label for="form_scan" class="block text-gray-700">Scanned Application Form</label>
            <input type="file" name="form_scan" id="form_scan" class="w-full p-2 border rounded @error('form_scan') border-red-500 @enderror" accept=".pdf,.jpg,.png" required>
            @error('form_scan')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
            <img id="form_scan_preview" class="hidden mt-2 max-w-full h-auto" />
        </div>
        <div class="mb-4">
            <label for="payment_proof" class="block text-gray-700">Proof of Payment</label>
            <input type="file" name="payment_proof" id="payment_proof" class="w-full p-2 border rounded @error('payment_proof') border-red-500 @enderror" accept=".pdf,.jpg,.png" required>
            @error('payment_proof')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
            <img id="payment_proof_preview" class="hidden mt-2 max-w-full h-auto" />
        </div>
        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">Submit Application</button>
    </form>
</div>

@push('scripts')
<script>
    function previewFile(input, previewId) {
        const file = input.files[0];
        const preview = document.getElementById(previewId);
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('hidden');
        }
    }

    document.getElementById('form_scan').addEventListener('change', function() {
        previewFile(this, 'form_scan_preview');
    });

    document.getElementById('payment_proof').addEventListener('change', function() {
        previewFile(this, 'payment_proof_preview');
    });
</script>
@endpush
@endsection