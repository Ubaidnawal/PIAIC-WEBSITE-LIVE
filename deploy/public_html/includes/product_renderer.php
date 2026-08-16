<?php
function get_products_by_page($page = 'home') {
    global $pdo;
    if (!isset($pdo)) {
        require_once __DIR__ . '/db_connect.php';
    }
    $stmt = $pdo->prepare("SELECT * FROM products WHERE page = ? AND status = 'Active' ORDER BY sort_order ASC");
    $stmt->execute([$page]);
    return $stmt->fetchAll();
}

function render_product_card($p) {
    $id = htmlspecialchars($p['platform'] ?? 'product_' . $p['id']);
    $name = htmlspecialchars($p['product_name']);
    $image = htmlspecialchars($p['product_image'] ?? '../Image/placeholder.jpg');
    $short_desc = htmlspecialchars($p['short_desc'] ?? '');
    $subtitle = htmlspecialchars($p['subtitle'] ?? '');
    $price = number_format($p['product_price'], 2);
    $old_price = $p['old_price'] ? number_format($p['old_price'], 2) : '';
    $discount = htmlspecialchars($p['discount_label'] ?? '');
    $qty_label = htmlspecialchars($p['quantity_label'] ?? '1 Account');
    $stock_count = (int)($p['stock_count'] ?? 0);
    $rating_count = (int)($p['rating_count'] ?? 0);
    $badge_type = htmlspecialchars($p['badge_type'] ?? '');
    $badge_label = htmlspecialchars($p['badge_label'] ?? '');

    $features = [];
    if ($p['features']) {
        $feats = json_decode($p['features'], true);
        if (is_array($feats)) $features = $feats;
    }

    $badge_icons = ['best' => 'fa-star', 'hot' => 'fa-fire', 'prem' => 'fa-crown', 'new' => 'fa-bolt', 'trend' => 'fa-chart-line'];
    $badge_icon = $badge_icons[$badge_type] ?? 'fa-tag';

    ob_start();
?>
<div class="col" data-product-id="<?= $id ?>">
    <div class="attract-card">
        <?php if ($badge_label): ?>
        <div class="badge-extra badge-<?= $badge_type ?>"><i class="fas <?= $badge_icon ?>"></i> <?= $badge_label ?></div>
        <?php endif; ?>
        <div class="card-top-image">
            <img src="<?= $image ?>" alt="<?= $name ?>">
        </div>
        <div class="card-content">
            <h3 class="card-title"><em><?= $name ?></em></h3>
            <?php if ($short_desc): ?>
            <p class="short-desc"><em><?= $short_desc ?></em></p>
            <?php endif; ?>
            <?php if ($subtitle): ?>
            <h5><em><?= $subtitle ?></em></h5>
            <?php endif; ?>
            <div class="product-rating">
                <div class="star-rating" data-product="<?= $id ?>"></div>
                <span class="rating-count" data-product="<?= $id ?>">(<?= $rating_count ?> reviews)</span>
            </div>
            <div class="price-modern">
                <span class="current-price"><span class="price-unit">$</span><?= $price ?></span>
                <?php if ($old_price): ?>
                <span class="old-price">$<?= $old_price ?></span>
                <?php endif; ?>
                <?php if ($discount): ?>
                <span class="discount-badge"><?= $discount ?></span>
                <?php endif; ?>
                <span class="qty-badge"><i class="fas fa-database"></i> <?= $qty_label ?></span>
            </div>
            <div class="stock-info"><i class="fas fa-check-circle in-stock"></i> In Stock — <strong><?= $stock_count ?></strong> available</div>
            <?php if (!empty($features)): ?>
            <div class="features-mega">
                <?php foreach ($features as $feat): ?>
                <div class="feat"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($feat) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <div class="btn-group-premium">
                <button class="btn-outline-details detailBtn" data-name="<?= $name ?>"><i class="fas fa-eye"></i> Details</button>
                <button class="btn-gradient-cart addCartBtn" data-name="<?= $name ?>" data-price="<?= $p['product_price'] ?>"><i class="fas fa-shopping-cart"></i> <span class="cart-text">Add to Cart</span><span class="spinner"></span></button>
            </div>
        </div>
    </div>
</div>
<?php
    return ob_get_clean();
}

function render_product_grid($products) {
    $html = '';
    foreach ($products as $p) {
        $html .= render_product_card($p);
    }
    return $html;
}
