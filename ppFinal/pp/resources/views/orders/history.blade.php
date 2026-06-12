<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Categories - E-Commerce Platform</title>
 <script src="https://cdn.tailwindcss.com"></script>
    {{-- CSS files - assuming they are in public/css/ --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}" />
   
</head>
<body>
     <header class="header">
        {{-- Logo as a link to home page (using Laravel's url() helper) --}}
        <a href="{{ url('/') }}" class="logo-link">
            <div class="logo">
                {{-- Ensure 'e-commerce_logo.jpg' is in public/photos/ --}}
                <img src="{{ asset('photos/e-commerce_logo.jpg') }}" alt="E-commerce Logo">
            </div>
        </a>
        <nav class="navbar">
            <ul>
                {{-- Navigation links using Laravel's url() helper --}}
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/categories') }}">Categories</a></li>
                <li><a href="{{ url('/#about') }}">About Us</a></li>
                <li><a href="{{ url('/#templates') }}">Templates</a></li>
                <li><a href="{{ url('/#success') }}">Feedback</a></li>
                <li><a href="{{ url('/#contact') }}">Contact</a></li>
                <li><a href="{{ route('orders.history') }}">Orders</a></li>
                {{-- New Icon Buttons for Cart and Account --}}
                <li>
                    <button id="cart-icon-button" class="icon-button">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cart-count" class="cart-badge">0</span>
                    </button>
                </li>
                <li>
                    @guest
                        <a href="{{ url('/login') }}" class="icon-button" id="login-icon-button">
                            <i class="fas fa-user-circle"></i>
                        </a>
                    @else
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="icon-button" id="logout-icon-button">
                                <i class="fas fa-sign-out-alt"></i> {{-- Or a user icon if staying logged in --}}
                            </button>
                        </form>
                    @endguest
                </li>
            </ul>
        </nav>
    </header>
    </head>
    <body>
<br/>
<br/>
<br/>
<br/>
<div class="max-w-8xl mx-auto bg-white p-6 rounded-xl shadow-md space-y-6">

    <h1 class="text-2xl font-bold mb-6">Orders History</h1>

    @if($orders->isEmpty())
        <p class="text-gray-600">You haven't placed any orders yet.</p>
    @else
        <!-- Table layout for large screens -->
        <div class="hidden md:block">
            <table class="w-full table-auto border border-gray-300 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-3 py-2">Product</th>
                        <th class="border px-3 py-2">Quantity</th>
                        <th class="border px-3 py-2">Total Price</th>
                        <th class="border px-3 py-2">Delivery</th>
                        <!-- <th class="border px-3 py-2">Status</th>-->
                        <th class="border px-3 py-2">Vendor</th>
                        <th class="border px-3 py-2">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-3 py-2">{{ $order->product_name }}</td>
                            <td class="border px-3 py-2">{{ $order->quantity }}</td>
                            <td class="border px-3 py-2">$ {{ number_format($order->total_price, 2) }}</td>
                            <td class="border px-3 py-2">
                                {{ $order->delivery_name }}<br>
                                {{ $order->delivery_address }}<br>
                                {{ $order->delivery_email }}
                            </td>
                            <!-- <td class="border px-3 py-2">{{ ucfirst($order->status) }}</td>-->
                            <td class="border px-3 py-2">
                                {{ $order->vendor->store_name ?? 'N/A' }}
                            </td>
                            <td class="border px-3 py-2">{{ $order->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Card layout for small screens -->
        <div class="md:hidden space-y-4">
            @foreach($orders as $order)
                <div class="border border-gray-300 rounded-lg p-4 shadow-sm bg-white">
                    <h2 class="text-lg font-semibold text-gray-800">{{ $order->product_name }}</h2>
                    <p class="text-sm text-gray-600">Quantity: <strong>{{ $order->quantity }}</strong></p>
                    <p class="text-sm text-gray-600">Total: <strong>$ {{ number_format($order->total_price, 2) }}</strong></p>
                    <p class="text-sm text-gray-600 mt-2">
                        <span class="font-medium text-gray-700">Delivery:</span><br>
                        {{ $order->delivery_name }}<br>
                        {{ $order->delivery_address }}<br>
                        {{ $order->delivery_email }}
                    </p>
                    <p class="text-sm text-gray-600 mt-2">Status: 
                        <span class="inline-block px-2 py-0.5 rounded bg-blue-100 text-blue-700 text-xs">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p class="text-sm text-gray-600">Vendor: {{ $order->vendor->store_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500 mt-1">Date: {{ $order->created_at->format('Y-m-d') }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
<br/>
<br/>
<br/>
<br/>
<br/>
<footer class="footer">
    <ul>
      <li>ABOUT</li>
      <li>Add-ons</li>
      <li>Feature</li>
      <li>Pricing</li>
      <li>Success Story</li>
      <li>Customer</li>
    </ul>
    <ul>
      <li>PLATFORM</li>
      <li>Adobe Commerce</li>
      <li>Shopify</li>
      <li>Wix</li>
    </ul>
    <ul>
      <li>RESOURCE</li>
      <li>Blog</li>
      <li>Knowledge Base</li>
      <li>Privacy Policy</li>
    </ul>
    <ul>
      <li>LOCATION</li>
      <li><img src="{{ asset('photos/combodia.jpg') }}" alt="Cambodia"> Cambodia</li>
      <li>Phnom Penh</li>
    </ul>
  </footer>
   {{-- Cart Pop-up Modal Structure --}}
    <div id="cartModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>Your Shopping Bag</h2>
            <div id="modal-cart-items">
                {{-- Cart items will be rendered here by JavaScript --}}
                <p class="text-center text-gray-500 empty-cart-message">Your shopping bag is empty.</p>
            </div>
            <div class="modal-cart-summary">
                <p>Total: $<span id="modal-cart-total">0.00</span></p>
            </div>
            <div class="modal-buttons">
                <button id="continue-shopping-button">Continue Shopping</button>
                {{-- CHANGED: Now a direct link --}}
                <a href="{{ url('/payment') }}" id="secure-checkout-button" class="button-link">Secure Checkout</a>
            </div>
        </div>
    </div>
</body>
</html>
