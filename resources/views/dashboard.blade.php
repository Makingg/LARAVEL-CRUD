<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home - Real Estate Management System</title>
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
   @include('components.navbar')

   <div class="main-container">
       <div class="dashboard-hero">
           <h1> Real Estate Management System</h1>
           <p>Manage your properties efficiently and effectively</p>
           <a href="{{ route('products.index') }}" class="btn btn-primary">View All Properties →</a>
       </div>

       <div class="dashboard-cards">
           <div class="card">
               <div class="card-icon"></div>
               <h3 class="card-title">View Records</h3>
               <p class="card-text">Browse and manage all your property listings</p>
               <a href="{{ route('products.index') }}" class="card-link">View Now →</a>
           </div>

           <div class="card">
               <div class="card-icon"></div>
               <h3 class="card-title">Add Property</h3>
               <p class="card-text">Create a new property listing in minutes</p>
               <a href="{{ route('products.create') }}" class="card-link">Add Now →</a>
           </div>

           <div class="card">
               <div class="card-icon"></div>
               <h3 class="card-title">Manage</h3>
               <p class="card-text">Edit, update, or remove property listings</p>
               <a href="{{ route('products.index') }}" class="card-link">Manage →</a>
           </div>
       </div>

       <div class="features">
           <h2> Key Features</h2>
           <div class="feature-list">
               <div class="feature-item">Complete property management</div>
               <div class="feature-item">Easy to use interface</div>
               <div class="feature-item">Real-time updates</div>
               <div class="feature-item">Responsive design</div>
               <div class="feature-item">Price tracking</div>
               <div class="feature-item">Inventory management</div>
           </div>
       </div>

       <div class="dashboard-tip">
           <p>Tip: Use the navigation bar above to access different sections of the system</p>
       </div>
   </div>
</body>
</html>