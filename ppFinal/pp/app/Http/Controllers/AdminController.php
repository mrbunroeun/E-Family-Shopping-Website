<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VendorRequest;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;

class AdminController extends Controller
{
    // Optional: Add middleware to restrict access to authenticated admins
    public function __construct()
    {
        $this->middleware('auth');
        // $this->middleware('can:isAdmin'); // Uncomment if you have a policy or middleware for admin
    }

    // Dashboard showing all vendors and counts
    public function dashboard()
    {
        $vendors = VendorRequest::all();
        $pendingCount = VendorRequest::where('status', 'pending')->count();
        $customersCount = User::where('role', 'user')->count();
        $newOrdersCount = Order::where('status', 'pending')->count();

        return view('admin.dashboard', compact('vendors', 'customersCount', 'newOrdersCount', 'pendingCount'));
    }

    // Show edit form for a single vendor
    public function editVendor($id)
    {
        $vendor = VendorRequest::findOrFail($id);
        $pendingCount = VendorRequest::where('status', 'pending')->count();

        return view('admin.edit', compact('vendor', 'pendingCount'));
    }

    // Update vendor data from the edit form
    public function updateVendor(Request $request, $id)
    {
        $vendor = VendorRequest::findOrFail($id);

        // Validate all fields from the form
        $request->validate([
            'store_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'photos' => 'required|boolean',
            'delivery' => 'required|boolean',
            'payment' => 'required|string|max:255',
            'help' => 'required|boolean',
            'store_type' => 'required|integer|in:1,2,3,4',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        // Update all vendor fields with proper casting for booleans
        $vendor->store_name = $request->input('store_name');
        $vendor->owner_name = $request->input('owner_name');
        $vendor->email = $request->input('email');
        $vendor->phone = $request->input('phone');
        $vendor->address = $request->input('address');
        $vendor->location = $request->input('location');
        $vendor->photos = (bool) $request->input('photos');
        $vendor->delivery = (bool) $request->input('delivery');
        $vendor->payment = $request->input('payment');
        $vendor->help = (bool) $request->input('help');
        $vendor->store_type = $request->input('store_type');
        $vendor->status = $request->input('status');

        // Save changes to DB
        $vendor->save();

        // Redirect back to dashboard with success message
        return redirect()->route('admin.dashboard')->with('success', 'Vendor updated successfully.');
    }

    // Delete a vendor
    public function deleteVendor($id)
    {
        $vendor = VendorRequest::findOrFail($id);
        $vendor->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Vendor deleted successfully.');
    }

    // Show all orders with relations loaded
    public function orders()
    {
        $vendors = VendorRequest::all();
        $pendingCount = VendorRequest::where('status', 'pending')->count();
        $customersCount = User::where('role', 'user')->count();
        $newOrdersCount = Order::where('status', 'pending')->count();

        $orders = Order::with(['vendor', 'user'])->latest()->get();
        $pendingCount = VendorRequest::where('status', 'pending')->count();

        return view('admin.orders',  compact('orders','vendors', 'customersCount', 'newOrdersCount', 'pendingCount'));
    }

    public function showOrders()
{
    $orders = Order::with(['vendor', 'user'])->orderBy('created_at', 'desc')->get();
    $pendingCount = VendorRequest::where('status', 'pending')->count();

    return view('admin.orders', compact('orders', 'pendingCount'));
}

    // View a single customer details
    public function viewCustomer($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customer', compact('customer'));
    }

    // Show all customers
    public function customers()
    {
        $customers = User::all();
        $vendors = VendorRequest::all();
        $pendingCount = VendorRequest::where('status', 'pending')->count();
        $customersCount = User::where('role', 'user')->count();
        $newOrdersCount = Order::where('status', 'pending')->count();
        $pendingCount = VendorRequest::where('status', 'pending')->count();
        return view('admin.customers', compact('customers','vendors', 'customersCount', 'newOrdersCount', 'pendingCount'));
    }
    // Show all products
    public function products()
    {
        $products = Product::with('store')->get(); // Eager load store/vendor info
        $vendors = VendorRequest::all();
        $pendingCount = VendorRequest::where('status', 'pending')->count();
        $customersCount = User::where('role', 'user')->count();
        $newOrdersCount = Order::where('status', 'pending')->count();
        $pendingCount = VendorRequest::where('status', 'pending')->count();
        return view('admin.products', compact('products','vendors', 'customersCount', 'newOrdersCount', 'pendingCount'));
    }
}
