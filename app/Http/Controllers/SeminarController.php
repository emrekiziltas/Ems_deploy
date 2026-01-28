<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::where('user_id', auth()->id())->latest()->get();
        return response()->json($seminars);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);

        $seminar = Seminar::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'date' => $validated['date'],
        ]);

        return response()->json($seminar, 201);
    }

    public function update(Request $request, Seminar $seminar)
    {
        if ($seminar->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);

        $seminar->update($validated);

        return response()->json($seminar);
    }

    public function destroy(Seminar $seminar)
    {
        if ($seminar->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $seminar->delete();

        return response()->json(['message' => 'Seminar deleted successfully']);
    }
    public function show(Seminar $seminar)
    {
        if ($seminar->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($seminar);
    }
}
