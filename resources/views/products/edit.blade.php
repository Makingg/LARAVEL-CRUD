<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Property - Real Estate Management</title>
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
   @include('components.navbar')

   <div class="main-container">
       <div class="page-header">
           <h1 class="page-title">✎ Edit Property</h1>
       </div>

       <div class="form-container">
           @if($errors->any())
               <div class="error-list">
                   <ul>
                       @foreach($errors->all() as $error)
                           <li>{{ $error }}</li>
                       @endforeach
                   </ul>
               </div>
           @endif

           <form action="{{ route('products.update', $product->id) }}" method="POST">
               @csrf
               @method('PUT')

               <div class="form-group">
                   <label for="productname" class="form-label">Property Name / Address</label>
                   <input 
                       type="text" 
                       id="productname"
                       name="productname" 
                       class="form-control"
                       placeholder="e.g., Luxury Apartment in Downtown"
                       value="{{ $product->productname }}"
                       required>
               </div>

               <div class="form-group">
                   <label for="price" class="form-label">Price ($)</label>
                   <input 
                       type="number" 
                       id="price"
                       step="0.01" 
                       name="price" 
                       class="form-control"
                       placeholder="e.g., 250000.00"
                       value="{{ $product->price }}"
                       required>
               </div>

               <div class="form-group">
                   <label for="quantity" class="form-label">Quantity / Units Available</label>
                   <input 
                       type="number" 
                       id="quantity"
                       name="quantity" 
                       class="form-control"
                       placeholder="e.g., 1"
                       value="{{ $product->quantity }}"
                       required>
               </div>

               <div class="btn-group">
                   <button type="submit" class="btn btn-primary"> Update Property</button>
                   <a href="{{ route('products.index') }}" class="btn btn-secondary">← Back to Records</a>
               </div>
           </form>
       </div>
   </div>
</body>
</html>