<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>View Records - Real Estate Management</title>
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
   @include('components.navbar')

   <div class="main-container">
       <div class="page-header">
           <h1 class="page-title"> Property Records</h1>
       </div>

       @if(session('success'))
           <div class="success-message">
               ✓ {{ session('success') }}
           </div>
       @endif

       <div class="action-bar">
           <h2>All Properties</h2>
           <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add New Property</a>
       </div>

       @if($products->count() > 0)
           <div class="table-container">
               <table class="table">
                   <thead>
                       <tr>
                           <th>ID</th>
                           <th>Property Name</th>
                           <th>Price</th>
                           <th>Quantity</th>
                           <th>Actions</th>
                       </tr>
                   </thead>
                   <tbody>
                       @foreach($products as $product)
                           <tr>
                               <td><strong>#{{ $product->id }}</strong></td>
                               <td>
                                   <span class="property-badge">{{ $product->productname }}</span>
                               </td>
                               <td><strong>${{ number_format($product->price, 2) }}</strong></td>
                               <td>
                                   <span class="quantity-badge">{{ $product->quantity }}</span>
                               </td>
                               <td>
                                   <div class="table-actions">
                                       <a href="{{ route('products.edit', $product->id) }}" class="btn-edit">✎ Edit</a>
                                       <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="form-inline">
                                           @csrf
                                           @method('DELETE')
                                           <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this property?');">🗑 Delete</button>
                                       </form>
                                   </div>
                               </td>
                           </tr>
                       @endforeach
                   </tbody>
               </table>
           </div>
       @else
           <div class="table-container">
               <div class="empty-state">
                   <div class="empty-state-icon"></div>
                   <p class="empty-state-text">No properties found</p>
                   <a href="{{ route('products.create') }}" class="btn btn-primary">Create Your First Property</a>
               </div>
           </div>
       @endif
   </div>
</body>
</html>