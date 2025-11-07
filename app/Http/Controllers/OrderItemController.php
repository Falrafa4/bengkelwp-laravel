<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderItem;

class OrderItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ordersItem = OrderItem::all();
        return view('dashboard.admin.orders-item.index', compact('ordersItem'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admin.orders-item.manage');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'item_name' => 'required|min:3|max:100',
            'image_design' => 'required|max:255',
            'material' => 'required|min:3|max:100',
            'quantity' => 'required|integer|min:1'
        ]);

        OrderItem::create($validated);
        return redirect()->route('admin.ordersItem')->with('success', 'Data item pemesanan berhasil ditambahkan');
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
        $orderItemDetail = OrderItem::findOrFail($id);
        return view('dashboard.admin.orders-item.manage', compact('orderItemDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'item_name' => 'required|min:3|max:100',
            'image_design' => 'required|max:255',
            'material' => 'required|min:3|max:100',
            'quantity' => 'required|integer|min:1'
        ]);

        OrderItem::where('item_id', $id)->update($validated);
        return redirect()->route('admin.ordersItem')->with('success', 'Data item pemesanan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $orderItemDetail = OrderItem::findOrFail($id);
        $orderItemDetail->delete();
        return redirect()->route('admin.ordersItem')->with('success', 'Data item pemesanan berhasil dihapus');
    }
}
