<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
$page_title = 'Dashboard';

// Get counts
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE order_status != 'Cancelled'")->fetchColumn() ?: 0;
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'")->fetchColumn();
$processing = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Processing'")->fetchColumn();
$completed = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Completed'")->fetchColumn();
$contact_pending = $pdo->query("SELECT COUNT(*) FROM contact_requests WHERE status = 'Pending'")->fetchColumn();
$total_contacts = $pdo->query("SELECT COUNT(*) FROM contact_requests")->fetchColumn();

// Recent orders
$recent = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();

include 'includes/header.php';
?>
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_SESSION['success_message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>
<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= htmlspecialchars($_SESSION['error_message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>
<style>
    .dashboard-stat .card-body { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .dashboard-stat .card-body > div:first-child { flex: 1 1 auto; min-width: 0; }
    .dashboard-stat .stat-icon {
        font-size: 1.5rem;
        color: #fff;
        background: rgba(255, 255, 255, 0.18);
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .dashboard-stat .stat-icon-lg {
        font-size: 1.9rem;
        width: 60px;
        height: 60px;
    }
    .dashboard-stat h5 { margin-bottom: 2px; }
    .dashboard-stat h2 { margin-bottom: 0; word-break: break-word; }

    /* ── Tablet < 992px: tighten cards ── */
    @media (max-width: 991.98px) {
        .dashboard-stat .card-body { gap: 8px; }
        .dashboard-stat .stat-icon { width: 46px; height: 46px; font-size: 1.25rem; border-radius: 10px; }
        .dashboard-stat .stat-icon-lg { width: 52px; height: 52px; font-size: 1.6rem; }
        .dashboard-stat h2 { font-size: 1.5rem; }
    }

    /* ── Phone < 576px: cards are 50% wide ── */
    @media (max-width: 575.98px) {
        .dashboard-stat .card-body { gap: 6px; }
        .dashboard-stat .stat-icon { width: 40px; height: 40px; font-size: 1.1rem; border-radius: 9px; }
        .dashboard-stat .stat-icon-lg { width: 46px; height: 46px; font-size: 1.4rem; }
        .dashboard-stat h2 { font-size: 1.25rem; }
        .dashboard-stat h5 { font-size: 0.7rem; }
    }

    /* ── Small phone < 400px: keep cards usable ── */
    @media (max-width: 399.98px) {
        .dashboard-stat .card-body { flex-direction: column; align-items: flex-start; gap: 8px; }
        .dashboard-stat .stat-icon { align-self: flex-start; }
        .dashboard-stat h2 { font-size: 1.2rem; }
    }

    /* ── Tiny < 360px ── */
    @media (max-width: 359.98px) {
        .dashboard-stat .card-body { padding: 12px; }
        .dashboard-stat h2 { font-size: 1.15rem; }
        .dashboard-stat h5 { font-size: 0.68rem; }
    }
</style>

<div class="row stat-cards">
    <div class="col-6 col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Total Orders</h5>
                    <h2><?= $total_orders ?></h2>
                </div>
                <i class="fas fa-shopping-cart stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Revenue</h5>
                    <h2>$<?= number_format($total_revenue, 2) ?></h2>
                </div>
                <i class="fas fa-dollar-sign stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Products</h5>
                    <h2><?= $total_products ?></h2>
                </div>
                <i class="fas fa-box stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Pending</h5>
                    <h2><?= $pending ?></h2>
                </div>
                <i class="fas fa-clock stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row stat-cards">
    <div class="col-6 col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Processing</h5>
                    <h2><?= $processing ?></h2>
                </div>
                <i class="fas fa-spinner stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Completed</h5>
                    <h2><?= $completed ?></h2>
                </div>
                <i class="fas fa-check-circle stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Pending Contacts</h5>
                    <h2><?= $contact_pending ?></h2>
                </div>
                <i class="fas fa-envelope-open-text stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-dark mb-3">
            <div class="card-body dashboard-stat">
                <div>
                    <h5>Total Contacts</h5>
                    <h2><?= $total_contacts ?></h2>
                </div>
                <i class="fas fa-envelope stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<h4 class="section-title mt-4">Recent Orders</h4>
<div class="table-responsive">
<table class="table table-striped">
    <thead><tr><th>Order ID</th><th>Customer</th><th>Country</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
        <?php foreach ($recent as $order): ?>
            <tr>
                <td data-label="Order ID"><a href="order-details.php?order_id=<?= $order['order_id'] ?>"><?= $order['order_id'] ?></a></td>
                <td data-label="Customer"><?= htmlspecialchars($order['customer_name']) ?></td>
                <td data-label="Country"><?= htmlspecialchars($order['country'] ?? '') ?></td>
                <td data-label="Total">$<?= number_format($order['total_amount'], 2) ?></td>
                <td data-label="Status"><span class="badge bg-<?= $order['order_status'] == 'Pending' ? 'warning' : ($order['order_status'] == 'Processing' ? 'info' : ($order['order_status'] == 'Completed' ? 'success' : 'danger')) ?>"><?= $order['order_status'] ?></span></td>
                <td data-label="Date"><?= date('d-m-Y', strtotime($order['created_at'])) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php include 'includes/footer.php'; ?>
