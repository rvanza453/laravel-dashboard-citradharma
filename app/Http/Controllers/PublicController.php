<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Journal;
use App\Models\Conference;
use App\Models\Event;

class PublicController extends Controller
{
    public function index()
    {
        $journals = Journal::where('is_published', true)->latest()->take(3)->get();
        $conferences = Conference::orderBy('date', 'asc')->take(3)->get();
        $events = Event::orderBy('date', 'asc')->take(3)->get();
        
        return view('welcome', compact('journals', 'conferences', 'events'));
    }

    public function journals()
    {
        $journals = Journal::where('is_published', true)->latest()->paginate(9);
        return view('public.journals', compact('journals'));
    }

    public function conferences()
    {
        $conferences = Conference::orderBy('date', 'asc')->paginate(9);
        return view('public.conferences', compact('conferences'));
    }

    public function events()
    {
        $events = Event::orderBy('date', 'asc')->paginate(9);
        return view('public.events', compact('events'));
    }

    public function showConference($slug)
    {
        $conference = Conference::where('slug', $slug)->firstOrFail();
        return view('public.conference-show', compact('conference'));
    }

    public function showEvent($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        return view('public.event-show', compact('event'));
    }

    public function storeRegistration(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'affiliation' => 'required|string|max:255',
            'proof_of_payment' => 'required|image|max:2048', // Max 2MB
            'registrable_id' => 'required|integer',
            'registrable_type' => 'required|string',
            'category' => 'required|string',
        ]);

        $path = $request->file('proof_of_payment')->store('proofs', 'public');

        \App\Models\Registration::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'affiliation' => $request->affiliation,
            'category' => $request->category,
            'proof_of_payment' => $path,
            'registrable_id' => $request->registrable_id,
            'registrable_type' => $request->registrable_type,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Registration successful! Wait for confirmation.');
    }
}
