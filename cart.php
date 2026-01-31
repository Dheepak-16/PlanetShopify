<?php
require "includes/common.php";
session_start();
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Planet Shopify | Online Shopping Site for Men</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Delius Swash Caps' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Andika' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'includes/header_menu.php'; ?>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h3>Your Cart</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <?php
                                $sum = 0;
                                $user_id = $_SESSION['user_id'];
                                $query = "SELECT products.price AS Price, products.id, products.name AS Name 
                                          FROM users_products 
                                          JOIN products ON users_products.item_id = products.id 
                                          WHERE users_products.user_id='$user_id' AND status='Added To Cart'";
                                $result = mysqli_query($con, $query);
                                
                                if (mysqli_num_rows($result) >= 1) {
                                ?>
                                <thead>
                                    <tr>
                                        <th>Item Number</th>
                                        <th>Item Name</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($row = mysqli_fetch_array($result)) {
                                        $sum += $row["Price"];
                                        $id = $row["id"];
                                        echo "<tr>
                                                <td>#{$row['id']}</td>
                                                <td>{$row['Name']}</td>
                                                <td>Rs {$row['Price']}</td>
                                                <td><a href='cart-remove.php?id={$row['id']}' class='btn btn-outline-danger btn-sm'>Remove</a></td>
                                              </tr>";
                                    }
                                    ?>
                                    <tr>
                                        <td></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong>Rs <?php echo $sum; ?></strong></td>
                                        <td><a href="customer_details.php" class="btn btn-primary">Confirm Order</a></td>
                                    </tr>
                                </tbody>
                                <?php
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>Your cart is empty.</td></tr>";
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>
</html>
