@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Journals</h1>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                Browse our collection of peer-reviewed journals across various disciplines.
            </p>
        </div>
        
        <div class="mt-12 grid gap-6 lg:grid-cols-3 md:grid-cols-2">
            @forelse($journals as $journal)
                <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition duration-300">
                    @if($journal->cover_image)
                        <img class="h-48 w-full object-cover" src="{{ Storage::url($journal->cover_image) }}" alt="{{ $journal->title }}">
                    @else
                        <div class="h-48 w-full bg-gradient-to-r from-teal-400 to-blue-500 flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">{{ substr($journal->title, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $journal->title }}</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-3">{{ $journal->description }}</p>
                        <a href="{{ $journal->link }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-medium">Read Journal &rarr;</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-gray-500">
                    No journals found.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $journals->links() }}
        </div>
    </div>
</div>
@endsection
