 <div class="page-header">
     <h1>Dashboard Overview</h1>
     <div class="breadcrumb">
         <a href="#">Home</a> / <span>Dashboard</span>
     </div>
 </div>

 <!-- Stats Cards -->
 <div class="stats-cards">
     <div class="card stat-card">
         <div class="card-body">
             <div class="stat-icon bg-primary">
                 <i class="fas fa-shopping-cart"></i>
             </div>
             <div class="stat-info">
                 <h3>10</h3>
                 <p>Total Orders</p>
             </div>
         </div>
     </div>

     <div class="card stat-card">
         <div class="card-body">
             <div class="stat-icon bg-success">
                 <i class="fas fa-dollar-sign"></i>
             </div>
             <div class="stat-info">
                 <h3>₹24,780</h3>
                 <p>Total Revenue</p>
             </div>
         </div>
     </div>

     <div class="card stat-card">
         <div class="card-body">
             <div class="stat-icon bg-warning">
                 <i class="fas fa-paw"></i>
             </div>
             <div class="stat-info">
                 <h3>400</h3>
                 <p>Total Products</p>
             </div>
         </div>
     </div>

     <div class="card stat-card">
         <div class="card-body">
             <div class="stat-icon bg-info">
                 <i class="fas fa-users"></i>
             </div>
             <div class="stat-info">
                 <h3>100</h3>
                 <p>Total Customers</p>
             </div>
         </div>
     </div>
 </div>

 <!-- Charts Section -->
 <div class="row">
     <div class="col-md-8">
         <div class="card chart-card">
             <div class="card-header">
                 <h4>Sales Overview</h4>
             </div>
             <div class="card-body">
                 <div style="height: 300px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; color: var(--gray);">
                    
                 <canvas id="salesChart"></canvas>


                 </div>
             </div>
         </div>
     </div>
     <div class="col-md-4">
         <div class="card chart-card">
             <div class="card-header">
                 <h4>Top Categories</h4>
             </div>
             <div class="card-body">
                 <div style="height: 300px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; color: var(--gray);">
                    
                <canvas id="categoryChart"></canvas>

                 </div>
             </div>
         </div>
     </div>
 </div>

  