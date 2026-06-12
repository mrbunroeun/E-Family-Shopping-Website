{{-- resources/views/admin/edit.blade.php --}}

{{-- Removed the incorrect extends to avoid undefined variable error --}}
{{-- @extends('admin.dashboard') --}}
<link rel="stylesheet" href="{{ asset('css/EditAndOrder.css') }}">

<h1>Edit Vendor</h1>

<form action="{{ route('admin.vendors.update', $vendor->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Store Name</label>
    <input type="text" name="store_name" value="{{ $vendor->store_name }}" required>

    <label>Owner Name</label>
    <input type="text" name="owner_name" value="{{ $vendor->owner_name }}" required>

    <label>Email</label>
    <input type="email" name="email" value="{{ $vendor->email }}" required>

    <label>Phone</label>
    <input type="text" name="phone" value="{{ $vendor->phone }}" required>

    <label>Address</label>
    <input type="text" name="address" value="{{ $vendor->address }}" required>

    <label>Location</label>
    <input type="text" name="location" value="{{ $vendor->location }}" required>

    <label>Photos</label>
    <select name="photos">
        <option value="1" {{ $vendor->photos ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ !$vendor->photos ? 'selected' : '' }}>No</option>
    </select>

    <label>Delivery</label>
    <select name="delivery">
        <option value="1" {{ $vendor->delivery ? 'selected' : '' }}>Own</option>
        <option value="0" {{ !$vendor->delivery ? 'selected' : '' }}>Website</option>
    </select>

    <label>Payment</label>
    <input type="text" name="payment" value="{{ $vendor->payment }}" required>

    <label>Help</label>
    <select name="help">
        <option value="1" {{ $vendor->help ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ !$vendor->help ? 'selected' : '' }}>No</option>
    </select>

    <label>Store Type</label>
    <select name="store_type">
        <option value="1" {{ $vendor->store_type == 1 ? 'selected' : '' }}>Skin Care</option>
        <option value="2" {{ $vendor->store_type == 2 ? 'selected' : '' }}>Clothes</option>
        <option value="3" {{ $vendor->store_type == 3 ? 'selected' : '' }}>Accessory</option>
        <option value="4" {{ $vendor->store_type == 4 ? 'selected' : '' }}>Education Stuff</option>
    </select>

    <label>Status</label>
    <select name="status">
        <option value="pending" {{ $vendor->status === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ $vendor->status === 'approved' ? 'selected' : '' }}>Approved</option>
        <option value="rejected" {{ $vendor->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
    </select>

    <button type="submit">Update Vendor</button>
</form>
