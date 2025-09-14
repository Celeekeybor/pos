<?php
// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h5 class="text-center text-white mb-0 p-3">
            <i class="fas fa-cash-register me-2"></i>
            Click POS
        </h5>
    </div>
    
    <div class="sidebar-menu">
        <ul class="list-unstyled">
            <li class="sidebar-item <?php echo ($current_dir == 'Click' && $current_page == 'index.php') ? 'active' : ''; ?>">
                <a href="index.php" class="sidebar-link">
                    <i class="fas fa-tachometer-alt me-3"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="sidebar-item <?php echo ($current_dir == 'sales') ? 'active' : ''; ?>">
                <a href="../Click/sales/" class="sidebar-link">
                    <i class="fas fa-shopping-cart me-3"></i>
                    <span>Sales</span>
                </a>
            </li>
            
            <li class="sidebar-item <?php echo ($current_dir == 'inventory') ? 'active' : ''; ?>">
                <a href="../Click/inventory/" class="sidebar-link">
                    <i class="fas fa-boxes me-3"></i>
                    <span>Inventory</span>
                </a>
            </li>
            
            <li class="sidebar-item <?php echo ($current_dir == 'customers') ? 'active' : ''; ?>">
                <a href="../Click/customers/" class="sidebar-link">
                    <i class="fas fa-users me-3"></i>
                    <span>Customers</span>
                </a>
            </li>
            
            <li class="sidebar-item <?php echo ($current_dir == 'reports') ? 'active' : ''; ?>">
                <a href="../Click/reports/" class="sidebar-link">
                    <i class="fas fa-chart-bar me-3"></i>
                    <span>Reports</span>
                </a>
            </li>
            
            <li class="sidebar-item <?php echo ($current_dir == 'settings') ? 'active' : ''; ?>">
                <a href="../Click/settings/" class="sidebar-link">
                    <i class="fas fa-cog me-3"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="text-center text-white p-3">
            <small>v1.0.0</small>
        </div>
    </div>
</div>