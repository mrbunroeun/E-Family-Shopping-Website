<!-- Sidebar -->


<div class="flex-container">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-header">Admin Panel</div>
    <nav>
      <a href="{{route('admin.dashboard')}}" class="fas fa-chart-line"><i class="fas fa-chart-line"></i> Dashboard</a>
      <a href="{{ route('admin.products') }}"><i class="fas fa-box"></i> Products</a>
      <a href="#" class="active"><i class="fas fa-shopping-cart"></i> Orders</a>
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
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Address</th>
          <th>Email</th>
          <th>Product</th>
          <th>Quantity</th>
          <th>Total Price</th>
          <th>Ordered At</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($orders as $order)
          <tr>
            <td>{{$loop->iteration }}</td>
            <td>{{ $order->delivery_name }}</td>
            <td>{{ $order->delivery_address }}</td>
            <td>{{ $order->delivery_email }}</td>
            <td>{{ $order->product_name }}</td>
            <td>{{ $order->quantity }}</td>
            <td>${{ number_format($order->total_price, 2) }}</td>
            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="8" style="text-align:center;">No orders yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
    </section>
  </main>
</div>
