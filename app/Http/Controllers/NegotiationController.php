<?php

namespace App\Http\Controllers;

use App\Models\Negotiation;
use Illuminate\Http\Request;

class NegotiationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $negotiations = Negotiation::all();
        return view('dashboard.admin.negotiations.index', compact('negotiations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Ignored
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $negotiationDetail = Negotiation::findOrFail($id);
        return view('dashboard.admin.negotiations.manage', compact('negotiationDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'offer_id' => 'required|exists:offers,offer_id',
            'negotiation_date' => 'required|date',
            'negotiation_time' => 'required|date_format:H:i:s',
            'new_price' => 'required|numeric',
            'status' => 'in:Negosiasi,Disetujui,Ditolak'
        ]);

        Negotiation::where('negotiation_id', $id)->update($validated);
        return redirect()->route('admin.nego')->with('success', 'Data negosiasi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Ignored
    }
}
