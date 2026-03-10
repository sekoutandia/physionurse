<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Practitioner;
use Inertia\Inertia;

class PractitionerController extends Controller
{
    public function index(Request $request)
    {
        $query = Practitioner::with('user');

        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->whereHas('user', function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%");
            })->orWhere('specialty', 'like', "%{$searchTerm}%")
              ->orWhere('location', 'like', "%{$searchTerm}%");
        }

        $practitioners = $query->paginate(12);

        return Inertia::render('Practitioners/Index', [
            'practitioners' => $practitioners,
            'filters' => $request->only(['search'])
        ]);
    }

    public function show($id)
    {
        $practitioner = Practitioner::with(['user', 'availabilities' => function($q) {
            $q->where('is_available', true)
              ->where('start_time', '>', now())
              ->orderBy('start_time');
        }])->findOrFail($id);

        return Inertia::render('Practitioners/Show', [
            'practitioner' => $practitioner
        ]);
    }
}
