<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\StoreCustomerRequest;
use App\Http\Requests\Manager\UpdateCustomerRequest;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::all();

        return view('manager.customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();

        return view('manager.customers.create', compact('customers'));
    }

    public function store(StoreCustomerRequest $request)
    {
        $validated = $request->validated();

        $customer = Customer::create([
            'name'       => $validated['name'],
            'contact'    => $validated['contact'],
            'email'      => $validated['email'],
            'gst_number' => $validated['gst_number'],
            'address'    => $validated['address'],
        ]);

        return redirect()->route('manager.customers.index')->with('success', 'Customer ' . $customer->name . ' created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customers = Customer::find($id);

        return view('manager.customers.show', compact('customers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customers = Customer::find($id);

        return view('manager.customers.edit', compact('customers'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $validated = $request->validated();

        $customer->update([
            'name'       => $validated['name'],
            'contact'    => $validated['contact'],
            'email'      => $validated['email'],
            'gst_number' => $validated['gst_number'],
            'address'    => $validated['address'],
        ]);

        return redirect()->route('manager.customers.index')
            ->with('success', 'Customer ' . $customer->name . ' updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('manager.customers.index')
            ->with('success', 'Customer "' . $customer->name . '" deleted successfully.');
    }
}
