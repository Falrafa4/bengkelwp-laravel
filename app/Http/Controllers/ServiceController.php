<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('dashboard.admin.services.index', compact('services'));
    }

    public function edit(string $id)
    {
        $serviceDetail = Service::findOrFail($id);
        return view('dashboard.admin.services.manage', compact('serviceDetail'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'image' => 'required',
            'description' => 'nullable|min:5'
        ]);

        Service::where('service_id', $id)->update($validated);
        return redirect()->route('admin.services')->with('success', 'Data Service berhasil diperbarui');
    }
}
