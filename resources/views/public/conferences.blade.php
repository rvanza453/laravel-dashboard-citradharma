@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Conferences</h1>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                Upcoming and past conferences organized by Citradharma.
            </p>
        </div>
        
        <div class="mt-12 grid gap-6 lg:grid-cols-3 md:grid-cols-2">
            @forelse($conferences as $conference)
                <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition duration-300">
                    @if($conference->thumbnail)
                        <img class="h-48 w-full object-cover" src="{{ Storage::url($conference->thumbnail) }}" alt="{{ $conference->name }}">
                    @else
                        <div class="h-48 w-full bg-gradient-to-r from-purple-400 to-pink-500 flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">{{ substr($conference->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $conference->name }}</h3>
                        <div class="text-sm text-gray-500 mb-2">
                            <span class="mr-2"><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($conference->date)->format('M d, Y') }}</span>
                            <span><i class="fas fa-map-marker-alt"></i> {{ $conference->location }}</span>
                        </div>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-3">{{ $conference->description }}</p>
                        <a href="{{ $conference->link }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-medium">Details & Registration &rarr;</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-gray-500">
                    No conferences found.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $conferences->links() }}
        </div>
    </div>
</div>
@endsection
