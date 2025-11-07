<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\password;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::all();
        return view('dashboard.admin.customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admin.customers.manage');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'email|required|max:100',
            'customer_name' => 'required|min:3|max:50',
            'password' => 'required|min:6|max:255',
            'phone' => 'required|max:12',
            'account_type' => 'required',
            'company_name' => 'nullable|min:9|max:100',
            'role' => 'required|in:Admin,User',
        ]);
        $validated['password'] = Hash::make($validated['password']);

        Customer::create($validated);
        return to_route('admin.customers')->with('success', 'Data pelanggan berhasil ditambahkan');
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
        $customerDetail = Customer::findOrFail($id);
        return view('dashboard.admin.customers.manage', compact('customerDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'email' => 'email|required|max:100',
            'customer_name' => 'required|min:3|max:50',
            'password' => 'required|min:6|max:255',
            'phone' => 'required|max:12',
            'account_type' => 'required',
            'company_name' => 'nullable|min:9|max:100',
            'role' => 'required|in:Admin,User',
        ]);

        Customer::where('customer_id', $id)->update($validated);
        return to_route('admin.customers')->with('success', 'Data pelanggan berhasil diperbarui');
    }
    
    /**
     * Remove the specified resource from storage.
    */
    public function destroy(string $id)
    {
        $customerDetail = Customer::findOrFail($id);
        $customerDetail->delete();
        return redirect()->route('admin.customers')->with('success', 'Data pelanggan berhasil dihapus');
    }
}
