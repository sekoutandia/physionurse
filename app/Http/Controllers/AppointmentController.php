<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Availability;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['practitioner.user'])
            ->where('patient_id', Auth::id())
            ->orderBy('start_time', 'asc')
            ->get();

        return Inertia::render('Appointments/Index', [
            'appointments' => $appointments
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'practitioner_id' => 'required|exists:practitioners,id',
            'start_time' => 'required|date|after:now',
            'availability_id' => 'required|exists:availabilities,id',
        ]);

        // Find the availability and mark it as booked (not available)
        $availability = Availability::where('id', $request->availability_id)
            ->where('is_available', true)
            ->firstOrFail();

        $availability->update(['is_available' => false]);

        Appointment::create([
            'patient_id' => Auth::id(),
            'practitioner_id' => $request->practitioner_id,
            'start_time' => $request->start_time,
            'status' => 'scheduled',
            'notes' => $request->notes,
        ]);

        return redirect()->route('dashboard')->with('success', 'Appointment booked successfully.');
    }
}
