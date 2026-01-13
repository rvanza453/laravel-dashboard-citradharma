@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="relative h-64 md:h-96">
                @if($conference->thumbnail)
                    <img class="w-full h-full object-cover" src="{{ Storage::url($conference->thumbnail) }}" alt="{{ $conference->name }}">
                @else
                    <div class="w-full h-full bg-indigo-600 flex items-center justify-center">
                        <span class="text-white text-4xl font-bold">{{ substr($conference->name, 0, 1) }}</span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-black opacity-40"></div>
                <div class="absolute bottom-0 left-0 p-6 md:p-12 text-white">
                    <h1 class="text-3xl md:text-5xl font-bold leading-tight">{{ $conference->name }}</h1>
                    <p class="mt-2 text-lg md:text-xl flex items-center">
                        <svg class="h-6 w-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ \Carbon\Carbon::parse($conference->date)->format('F j, Y') }}
                    </p>
                    <p class="mt-1 text-lg md:text-xl flex items-center">
                        <svg class="h-6 w-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $conference->location }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-6 md:p-12">
                <div class="md:col-span-2 space-y-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">About the Conference</h2>
                        <div class="prose max-w-none text-gray-600">
                            {{ $conference->description }}
                        </div>
                    </div>
                    
                    @if($conference->benefits)
                    <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4">
                        <h3 class="text-lg font-bold text-indigo-800 mb-2">Benefits</h3>
                        <p class="text-indigo-700 whitespace-pre-line">{{ $conference->benefits }}</p>
                    </div>
                    @endif
                </div>

                <div class="md:col-span-1">
                    <div class="bg-white border rounded-lg shadow-sm p-6 sticky top-6">
                        <div class="mb-6">
                            <span class="block text-sm font-medium text-gray-500 uppercase tracking-wider">Registration Fee</span>
                            <span class="block text-3xl font-extrabold text-gray-900 mt-2">
                                {{ $conference->price > 0 ? 'IDR ' . number_format($conference->price, 0, ',', '.') : 'Free' }}
                            </span>
                        </div>

                        <form action="{{ route('registrations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <input type="hidden" name="registrable_id" value="{{ $conference->id }}">
                            <input type="hidden" name="registrable_type" value="App\Models\Conference">

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Address</label>
                                <input type="email" name="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="text" name="phone" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Affiliation / Institution</label>
                                <input type="text" name="affiliation" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                    <option value="Umum">Umum</option>
                                    <option value="Dosen">Dosen</option>
                                    <option value="Mahasiswa">Mahasiswa</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Proof of Payment</label>
                                <p class="text-xs text-gray-500 mb-1">Transfer to BCA 1234567890 a.n Citradharma</p>
                                <input type="file" name="proof_of_payment" required accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>

                            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                                Register Now
                            </button>
                        </form>
                        
                        @if (session('success'))
                            <div class="mt-4 p-3 bg-green-100 text-green-700 rounded-md text-sm">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mt-4 p-3 bg-red-100 text-red-700 rounded-md text-sm">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
