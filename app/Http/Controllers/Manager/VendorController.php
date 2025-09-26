<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\StoreVendorRequest;
use App\Http\Requests\Manager\UpdateVendorRequest;
use Illuminate\Http\Request;
use App\Models\Vendor;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = Vendor::all();

        return view('manager.vendors.index', compact('vendors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vendors = Vendor::all();

        return view('manager.vendors.create', compact('vendors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVendorRequest $request)
    {
        $validated = $request->validated();

        $vendor = Vendor::create([
            'name'       => $validated['name'],
            'contact'    => $validated['contact'],
            'email'      => $validated['email'],
            'gst_number' => $validated['gst_number'],
            'address'    => $validated['address'],
        ]);

        return redirect()->route('manager.vendors.index')->with('success', 'Vendor ' . $vendor->name . ' created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vendors = Vendor::find($id);

        return view('manager.vendors.show', compact('vendors'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vendors = Vendor::find($id);

        return view('manager.vendors.edit', compact('vendors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVendorRequest $request, Vendor $vendor)
    {
        $validated = $request->validated();

        $vendor->update([
            'name'       => $validated['name'],
            'contact'    => $validated['contact'],
            'email'      => $validated['email'],
            'gst_number' => $validated['gst_number'],
            'address'    => $validated['address'],
        ]);

        return redirect()->route('manager.vendors.index')
            ->with('success', 'Vendor ' . $vendor->name . ' updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vendors = Vendor::findOrFail($id);
        $vendors->delete();

        return redirect()->route('manager.vendors.index')
            ->with('success', 'Vendor "' . $vendors->name . '" deleted successfully.');
    }
}
