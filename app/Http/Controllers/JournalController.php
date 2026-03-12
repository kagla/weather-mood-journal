<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Journal::latest('date')->get();

        return view('index', compact('journals'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'weather' => 'required|in:sunny,cloudy,rainy,snowy',
            'mood' => 'required|in:very-happy,happy,neutral,sad,very-sad',
            'note' => 'nullable|max:500',
        ]);

        Journal::create($validated);

        return redirect('/')->with('success', '일기가 저장되었습니다.');
    }

    public function destroy(string $id)
    {
        $journal = Journal::findOrFail($id);
        $journal->delete();

        return redirect('/')->with('success', '일기가 삭제되었습니다.');
    }
}
