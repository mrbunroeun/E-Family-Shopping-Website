<!-- Sidebar -->


<div class="flex-container">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-header">Admin Panel</div>
    <nav>
      <a href="{{route('admin.dashboard')}}" class="fas fa-chart-line"><i class="fas fa-chart-line"></i> Dashboard</a>
      <a href="#" class="active"><i class="fas fa-box"></i> Products</a>
      <a href="{{ route('admin.orders') }}"><i class="fas fa-shopping-cart"></i> Orders</a>
      <a href="{{ route('admin.customers') }}"><i class="fas fa-user"></i> Customers</a>
      <a href="/"><i class="fas fa-home"></i> Website</a>
    </nav>
  </aside>

<!-- Main Content -->
<main class="main-content">
  <header class="header">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <h1>Orders</h1>
  </header>

  <!-- Stats cards -->
    <section class="stats-grid">
      <div class="stats-card">
        <h3>Pending Vendors</h3>
        <p>{{ $pendingCount }}</p>
      </div>
      <div class="stats-card">
        <h3>Total Vendors</h3>
        <p>{{ $vendors->count() }}</p>
      </div>
      <div class="stats-card">
        <h3>New Orders</h3>
        <p>{{ $newOrdersCount }}</p>
      </div>
      <!-- Revenue card commented as per your request -->
      <!--<div class="stats-card">
        <h3>Revenue</h3>
        <p>$254,000</p>
      </div>-->
      <div class="stats-card">
        <h3>Customers</h3>
        <p>{{ $customersCount ?? 0 }}</p>
      </div>
    </section>

    <!-- Vendors table -->
    <section class="table-wrapper">
  <div>
     <table class="min-w-full text-sm text-left border border-gray-200">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                  <!--  <th class="px-4 py-2 border">Image</th> -->
                    <th class="px-4 py-2 border">Product</th>
                     <th class="px-4 py-2 border">Description</th>
                    <th class="px-4 py-2 border">Variants</th>
                    <th class="px-4 py-2 border">Store</th>
                    <th class="px-4 py-2 border">Type</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr class="border-t hover:bg-gray-50">
                   <!--  <td class="px-4 py-2 border">
                        @php $images = $product->image ?? []; @endphp
                        @if(count($images))
                            <img src="{{ asset('storage/' . $images[0]) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-400">No Image</span>
                        @endif
                    </td> -->
                    <td class="px-4 py-2 border">
                        <div class="font-bold">{{ $product->name }}</div>
                    </td>
                    <td>
                         <div class="text-xs text-gray-600">{{ Str::limit($product->description, 100) }}</div>
                    </td>
                    <td class="px-4 py-2 border text-xs space-y-1">
                        @foreach ($product->variants ?? [] as $variant)
                            <div>
                                📏 <strong>{{ $variant['size'] }}</strong>,
                                💰 ${{ number_format($variant['price'], 2) }},
                                📦 {{ $variant['quantity'] }}
                            </div>
                        @endforeach
                    </td>
                    <td class="px-4 py-2 border text-sm">
                        {{ $product->store->store_name ?? 'N/A' }}
                        
                    </td>
                    <td>
                      <span class="text-xs text-gray-500">
                            @php
                                $types = [1 => 'Skincare', 2 => 'Clothing', 3 => 'Accessories', 4 => 'Education'];
                                echo $types[$product->store->store_type ?? 0] ?? 'Unknown';
                            @endphp
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
  </div>
    </section>
  </main>
</div>
