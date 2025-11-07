<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::all();
        return view('dashboard.admin.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admin.orders.manage');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,customer_id',
            'service_id' => 'required|exists:services,service_id',
            'order_date' => 'required|date',
            'street_name' => 'required|max:100',
            'district' => 'required|max:100',
            'city/regency' => 'required|max:100',
            'province' => 'required|max:100',
            'postal_code' => 'required|max:5',
            'detail_address' => 'nullable|max:255',
            'estimate_time' => 'required|date',
            'status' => 'in:Menunggu Penawaran,Penawaran Diterbitkan,Negosiasi Penawaran,Dalam Proses,Menunggu Pembayaran,Pembayaran Sedang Dikonfirmasi,Selesai,Dibatalkan'
        ]);

        Order::create($validated);
        return redirect()->route('admin.orders')->with('success', 'Data pemesanan berhasil ditambahkan');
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
        $orderDetail = Order::findOrFail($id);
        return view('dashboard.admin.orders.manage', compact('orderDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,customer_id',
            'service_id' => 'required|exists:services,service_id',
            'order_date' => 'required|date',
            'street_name' => 'required|max:100',
            'district' => 'required|max:100',
            'city/regency' => 'required|max:100',
            'province' => 'required|max:100',
            'postal_code' => 'required|max:5',
            'detail_address' => 'nullable|max:255',
            'estimate_time' => 'required|date',
            'status' => 'in:Menunggu Penawaran,Penawaran Diterbitkan,Negosiasi Penawaran,Dalam Proses,Menunggu Pembayaran,Pembayaran Sedang Dikonfirmasi,Selesai,Dibatalkan'
        ]);

        Order::where('order_number', $id)->update($validated);
        return redirect()->route('admin.orders')->with('success', 'Data pemesanan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $orderDetail = Order::findOrFail($id);
        $orderDetail->delete();
        return redirect()->route('admin.orders')->with('success', 'Data pelanggan berhasil dihapus');
    }
}
