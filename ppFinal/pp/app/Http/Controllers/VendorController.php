<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\VendorRequest;

class VendorController extends Controller
{
    
    // Show vendor request form
    public function create()
    {
        if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please login first.');
        }
        //$vendor = VendorRequest::where('user_id', Auth::user()->id)->first();
        //if($vendor!=null)
        //{
            //if ($vendor || $vendor->status == 'approved') 
            //{
            //return redirect()->route('store.products', ['vendor' => $vendor->id]);
        //}
    //}
    return view('vendor.create');
    }

    // Store vendor request
    public function store(Request $request)
    {
        $request->validate([
            'store_name' => 'required',
            'owner_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'location' => 'required',
            'photos' => 'required|boolean',
            'delivery' => 'required|boolean',
            'payment' => 'required',
            'help' => 'required|boolean',
            'store_type' => 'required|integer',
        ]);

        $data = $request->all();

        if (Auth::check()) {
            $data['user_id'] = Auth::user()->id;
        }
        //$data['user_id'] = Auth::user()->id;
        VendorRequest::create($data);

        return redirect()->route('vendors.user');
    }

    // Vendor pending approval view
    public function thankyou()
    {
        return view('vendor.pending');
    }

    // Admin approves vendor request
    public function approve($id)
    {
        $vendor = VendorRequest::findOrFail($id);
        $vendor->status = 'approved';
        $vendor->save();

        return redirect()->route('admin.dashboard')->with('success', 'Vendor approved.');
    }

    // Admin rejects vendor request
    public function reject($id)
    {
        $vendor = VendorRequest::findOrFail($id);
        $vendor->status = 'rejected';
        $vendor->save();

        return redirect()->route('admin.dashboard')->with('error', 'Vendor rejected.');
    }

    // Vendor accesses store creation page if approved
    public function showStorePage()
    {
    // // You can still verify again for safety
    // $vendor = VendorRequest::where('user_id', Auth::id())->first();

    // if (!$vendor || $vendor->status !== 'approved') {
    //     return redirect()->route('vendor.pending')->with('error', 'You are not approved to access this page.');
    // }

    // return view('vendor.create_store', compact('vendor'));
    return view('vendor.create_store');
    }


    // AJAX: Check vendor approval status
    public function checkStatus(Request $request)
    {
        //$user = $request->user();
        //if (!$user) {
           // return response()->json(['error' => 'Unauthorized'], 401);
        //}
        $vendorRequest = VendorRequest::where('user_id', Auth::user()->id)->first();
        return response()->json([
            'approved' => $vendorRequest && $vendorRequest->status === 'approved',
        ]) ;
    }

    // Show form to edit vendor (admin)
    public function edit($id)
    {
        $vendor = VendorRequest::findOrFail($id);
        return view('admin.edit', compact('vendor'));
    }

    // Update vendor info (admin)
    public function update(Request $request, $id)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'photos' => 'required|boolean',
            'delivery' => 'required|boolean',
            'payment' => 'required|string|max:255',
            'help' => 'required|boolean',
            'store_type' => 'required|integer',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        $vendor = VendorRequest::findOrFail($id);

        $vendor->update($request->all());

        return redirect()->route('admin.dashboard')->with('success', 'Vendor updated successfully.');
    }

    // Delete vendor (admin)
    public function destroy($id)
    {
        $vendor = VendorRequest::findOrFail($id);
        $vendor->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Vendor deleted successfully.');
    }

    // Show all approved vendors (for admin)
public function index()
{
    $vendors = VendorRequest::where('status', 'approved')->get();
    return view('admin.vendors', compact('vendors'));
}
// Show vendors owned by the currently logged-in user

public function userVendors(Request $request)
{
    $query = VendorRequest::where('user_id', auth()->id()); // user's vendors

    if ($request->filled('search')) {
        $query->where('store_name', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('type')) {
        $query->where('store_type', $request->type);
    }

    $vendors = $query->latest()->get();

    return view('vendor.user_index', compact('vendors'));
}


}
