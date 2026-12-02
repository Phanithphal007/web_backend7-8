<?php
include '../conn.php';
$select = "SELECT
   user.id As user_id,
   user.name AS user_name,
   user.gender AS user_gender,
   user.total_spend AS user_spend,
   product.name AS product_name,
   product.price AS product_price,
   seller.name AS seller_name,
   seller.gender AS seller_gender
   FROM user 
   INNER JOIN product ON user.product_id=product.id
   INNER JOIN seller ON user.seller_id=seller.id
   ";

try {
    $data = mysqli_query($conn, $select);
?>
    <div class="product-control">
        <?php
        while ($result = mysqli_fetch_assoc($data)) {
        ?>
            <div class="card">

                <div class="card-header">
                    <h2>Purchase #00<?= $result['user_id'] ?></h2>
                    <span class="badge">Completed</span>
                </div>

                <div class="section">
                    <h3>User Information</h3>

                    <div class="info">
                        <span>Name</span>
                        <strong><?= $result['user_name'] ?></strong>
                    </div>

                    <div class="info">
                        <span>Gender</span>
                        <strong><?= $result['user_gender'] ?></strong>
                    </div>

                    <div class="info">
                        <span>Total Spend</span>
                        <strong>$<?= $result['user_spend'] ?></strong>
                    </div>
                </div>

                <div class="section">
                    <h3>Product Information</h3>

                    <div class="info">
                        <span>Product</span>
                        <strong><?= $result['product_name'] ?></strong>
                    </div>

                    <div class="info">
                        <span>Price</span>
                        <strong>$<?= $result['product_price'] ?></strong>
                    </div>
                </div>

                <div class="section">
                    <h3>Seller Information</h3>

                    <div class="info">
                        <span>Seller Name</span>
                        <strong><?= $result['seller_name'] ?></strong>
                    </div>

                    <div class="info">
                        <span>Gender</span>
                        <strong><?= $result['seller_gender'] ?></strong>
                    </div>
                </div>

                <button class="view-btn">View Details</button>
            </div>
        <?php
        }

        ?>
    </div>
<?php
} catch (mysqli_sql_exception $e) {
    echo $e->getMessage();
}

?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f1f5f9;
        padding: 40px;
    }

    .product-control {
        display: grid;
        width: 100%;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }

    .card {

        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .card-header h2 {
        font-size: 18px;
    }

    .badge {
        background: #dcfce7;
        color: #15803d;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    .section {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e2e8f0;
    }

    .section h3 {
        font-size: 15px;
        color: #2563eb;
        margin-bottom: 15px;
    }

    .info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
    }

    .info span {
        color: #64748b;
    }

    .info strong {
        color: #1e293b;
    }

    .view-btn {
        width: 100%;
        padding: 12px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }
</style>