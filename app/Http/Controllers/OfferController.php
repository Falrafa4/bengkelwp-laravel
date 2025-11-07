<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offers = Offer::all();
        return view('dashboard.admin.offers.index', compact('offers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admin.offers.manage');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'letter' => 'required|max:255',
            'price' => 'required|numeric',
            'estimate_date' => 'required|date',
            'offer_date' => 'required|date',
            'offer_time' => 'required|date_format:H:i:s',
            'status' => 'in:Penawaran Diterbitkan,Negosiasi,Disetujui,Terbit Baru'
        ]);

        Offer::create($validated);
        return redirect()->route('admin.offers')->with('success', 'Data penawaran berhasil ditambahkan');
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
        $offer = Offer::findOrFail($id);
        return view('dashboard.admin.offers.manage', compact('offer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'letter' => 'required|max:255',
            'price' => 'required|numeric',
            'estimate_date' => 'required|date',
            'offer_date' => 'required|date',
            'offer_time' => 'required|date_format:H:i:s',
            'status' => 'in:Penawaran Diterbitkan,Negosiasi,Disetujui,Terbit Baru'
        ]);

        Offer::where('offer_id', $id)->update($validated);
        return redirect()->route('admin.offers')->with('success', 'Data penawaran berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $offer = Offer::findOrFail($id);
        $offer->delete();
        return redirect()->route('admin.offers')->with('success', 'Data penawaran berhasil dihapus');
    }
}
