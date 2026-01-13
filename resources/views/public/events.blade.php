@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Events</h1>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                Join our workshops, seminars, and networking events.
            </p>
        </div>
        
        <div class="mt-12 grid gap-6 lg:grid-cols-3 md:grid-cols-2">
            @forelse($events as $event)
                <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition duration-300">
                    @if($event->thumbnail)
                        <img class="h-48 w-full object-cover" src="{{ Storage::url($event->thumbnail) }}" alt="{{ $event->title }}">
                    @else
                        <div class="h-48 w-full bg-gradient-to-r from-orange-400 to-red-500 flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">{{ substr($event->title, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $event->title }}</h3>
                        <div class="text-sm text-gray-500 mb-2">
                            <span class="mr-2"><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($event->date)->format('M d, Y H:i') }}</span>
                            <span><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</span>
                        </div>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-3">{{ $event->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-gray-500">
                    No events found.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection
