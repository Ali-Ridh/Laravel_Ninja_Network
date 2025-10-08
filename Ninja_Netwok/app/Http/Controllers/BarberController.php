<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barber;
use App\Models\Barbershop;

class BarberController extends Controller
{
    public function index() {
        $barbers = Barber::with('barbershop')->orderBy('id', 'desc')->paginate(10);
        return view('barbers.index', ['barbers' => $barbers]);
    }
    public function create() {
        $barbershops = Barbershop::all();

        return view('barbers.create', ['barbershops' => $barbershops]);
    }
    public function show($id) {
        $barber = Barber::with('barbershop')->findOrFail($id);
        return view('barbers.show', compact('barber'));
    }

    public function store(Request $request) {
        // Validate and store the barber data
        // For now, just return a success message
        $request->validate([
            'Name' => 'required|string|max:255',
            'Job' => 'required|string|max:255',
            'Age' => 'required|integer|min:18',
            'barbershop_id' => 'required|exists:barbershops,id',
        ]);
        Barber::create($request->all());
        return redirect()->route('barbers.index')->with('success', 'Barber created successfully!');
    }
    public function destroy(Barber $barber) {
        $barber = Barber::findOrFail($barber->id);
        $barber->delete();
        return redirect()->route('barbers.index')->with('success', 'Barber deleted successfully!');
    }
}
