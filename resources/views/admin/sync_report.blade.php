@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold text-[#c084fc] mb-4">Image Sync Report</h1>
    <p class="mb-4">Files scanned: {{ count($files) }}</p>
    <div class="bg-[#0F0F23]/60 p-4 rounded-md border border-purple-500/30 mb-4">
        @foreach($report as $r)
            <div class="text-sm text-gray-200">- {{ $r }}</div>
        @endforeach
    </div>
    <div class="text-sm text-gray-300">Updated: {{ $updated }}</div>
</div>
@endsection
