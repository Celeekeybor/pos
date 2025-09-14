<?php
require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Dashboard Overview</h2>
            <div>
                <span class="badge bg-light-green text-green me-2">Today: <?php echo date('F j, Y'); ?></span>
                <span class="badge bg-light-purple text-purple"><?php echo ucfirst($_SESSION['role']); ?> Mode</span>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Today's Sales</h6>
                        <h3 class="card-text">$2,548.75</h3>
                        <span class="badge bg-light text-green">+12%</span>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Total Products</h6>
                        <h3 class="card-text">1,247</h3>
                        <span class="badge bg-light text-purple">+8%</span>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-box fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Customers</h6>
                        <h3 class="card-text">584</h3>
                        <span class="badge bg-light text-primary">+5%</span>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Low Stock Items</h6>
                        <h3 class="card-text">12</h3>
                        <span class="badge bg-light text-warning">Attention</span>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Recent Activity -->
<div class="row">
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Sales Overview</h5>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-secondary active">Daily</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Weekly</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Monthly</button>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-placeholder" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                    <div class="text-center text-muted">
                        <i class="fas fa-chart-line fa-3x mb-3"></i>
                        <p>Sales chart visualization will be displayed here</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Transactions</h5>
                <a href="sales/" class="btn btn-sm btn-green">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">#INV-00125</h6>
                                <small class="text-muted">Today, 10:30 AM • John Doe</small>
                            </div>
                            <span class="badge bg-success rounded-pill">$125.99</span>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">#INV-00124</h6>
                                <small class="text-muted">Today, 09:45 AM • Jane Smith</small>
                            </div>
                            <span class="badge bg-success rounded-pill">$89.50</span>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">#INV-00123</h6>
                                <small class="text-muted">Today, 09:15 AM • Robert Johnson</small>
                            </div>
                            <span class="badge bg-success rounded-pill">$215.75</span>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">#INV-00122</h6>
                                <small class="text-muted">Today, 08:50 AM • Sarah Wilson</small>
                            </div>
                            <span class="badge bg-success rounded-pill">$156.30</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-6 text-center mb-3">
                        <a href="sales/" class="btn btn-lg btn-green d-block p-3">
                            <i class="fas fa-cash-register fa-2x mb-2"></i>
                            <span>New Sale</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 text-center mb-3">
                        <a href="inventory/" class="btn btn-lg btn-purple d-block p-3">
                            <i class="fas fa-box fa-2x mb-2"></i>
                            <span>Add Product</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 text-center mb-3">
                        <a href="customers/" class="btn btn-lg btn-primary d-block p-3">
                            <i class="fas fa-user-plus fa-2x mb-2"></i>
                            <span>Add Customer</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 text-center mb-3">
                        <a href="reports/" class="btn btn-lg btn-info d-block p-3">
                            <i class="fas fa-chart-pie fa-2x mb-2"></i>
                            <span>View Reports</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';