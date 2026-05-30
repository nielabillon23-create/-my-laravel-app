<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::where('user_id', Auth::id())->latest()->paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'type'    => 'required|in:Regular,VIP,Corporate',
        ]);

        Customer::create([
            'user_id' => Auth::id(),
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'type'    => $request->type,
        ]);

        return redirect()->route('customers.index')->with('toast_success', 'Customer added successfully!');
    }

    public function update(Request $request, Customer $customer)
    {
        $this->authorize('update', $customer);

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'type'    => 'required|in:Regular,VIP,Corporate',
        ]);

        $customer->update($request->only('name', 'email', 'phone', 'address', 'type'));

        return redirect()->route('customers.index')->with('toast_success', 'Customer updated successfully!');
    }

    public function destroy(Customer $customer)
    {
        $this->authorize('delete', $customer);
        $customer->delete();
        return redirect()->route('customers.index')->with('toast_success', 'Customer deleted successfully!');
    }

    public function create() { return view('customers.index'); }
    public function show(Customer $customer) {}
    public function edit(Customer $customer) { return view('customers.index'); }
}
?>