@extends('layouts.app')

@section('content')
<div class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="50,0 100,0 50,100 0,100" />
            </svg>

            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">Welcome to</span>
                        <span class="block text-indigo-600 xl:inline">Citradharma Dashboard</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Explore our curated collection of scientific journals, upcoming conferences, and academic events. Join our community of researchers and innovators.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="{{ route('public.journals') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                                Browse Journals
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="{{ route('public.conferences') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:py-4 md:text-lg md:px-10">
                                Conferences
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1557804506-669a67965ba0?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1267&q=80" alt="Team working">
    </div>
</div>

<!-- Highlight Sections -->
<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Journals -->
        <div class="mb-16">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-extrabold text-gray-900">Latest Journals</h2>
                <a href="{{ route('public.journals') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">View all &rarr;</a>
            </div>
            <div class="grid gap-6 lg:grid-cols-3">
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
                            <h3 class="text-lg font-medium text-gray-900 truncate" title="{{ $journal->title }}">{{ $journal->title }}</h3>
                            <p class="mt-2 text-sm text-gray-500 line-clamp-3">{{ $journal->description }}</p>
                            <div class="mt-4">
                                <a href="{{ $journal->link }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Read Journal</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500 py-4">No journals available yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Conferences -->
        <div class="mb-16">
             <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-extrabold text-gray-900">Upcoming Conferences</h2>
                <a href="{{ route('public.conferences') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">View all &rarr;</a>
            </div>
            <div class="grid gap-6 lg:grid-cols-3">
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
                            <h3 class="text-lg font-medium text-gray-900">{{ $conference->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::parse($conference->date)->format('F j, Y') }} • {{ $conference->location }}</p>
                            <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ $conference->description }}</p>
                             <div class="mt-4">
                                <a href="{{ route('public.conferences.show', $conference->slug) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">More Details</a>
                            </div>
                        </div>
                    </div>
                 @empty
                    <div class="col-span-3 text-center text-gray-500 py-4">No conferences scheduled.</div>
                @endforelse
            </div>
        </div>

        <!-- Events -->
        <div>
             <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-extrabold text-gray-900">Events</h2>
                <a href="{{ route('public.events') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">View all &rarr;</a>
            </div>
            <div class="grid gap-6 lg:grid-cols-3">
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
                            <h3 class="text-lg font-medium text-gray-900">{{ $event->title }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::parse($event->date)->format('F j, Y') }} • {{ $event->location }}</p>
                            <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ $event->description }}</p>
                            <div class="mt-4">
                                <a href="{{ route('public.events.show', $event->slug) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">More Details</a>
                            </div>
                        </div>
                    </div>
                 @empty
                    <div class="col-span-3 text-center text-gray-500 py-4">No events scheduled.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
