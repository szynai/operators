<?php
// Product
$p1Name = "Hirono";
$p1UnitPrice = 600;
$p1Qty = 2;

$p2Name = "Skull Panda";
$p2UnitPrice = 700;
$p2Qty = 1;

$p3Name = "Space Molly";
$p3UnitPrice = 350;
$p3Qty = 3;

// Customer
$fullName = "Shaznay Anne Ojeda";
$membership = "Customer is a Member.";

// Calculations 
$p1Total = $p1UnitPrice * $p1Qty;
$p2Total = $p2UnitPrice * $p2Qty;
$p3Total = $p3UnitPrice * $p3Qty;

$subTotalAmount = $p1Total + $p2Total + $p3Total;

$discountRegular = $subTotalAmount * 0.10;
$discountMember = $subTotalAmount * 0.05;
$discountSum = $discountRegular + $discountMember;

$shippingCost = 150;

$totalToPay = $subTotalAmount - $discountSum + $shippingCost;

$itemsPurchased = $p1Qty + $p2Qty + $p3Qty;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order Summary</title>
</head>
<body>
    <h1>Online Pop Mart Store Order Summary</h1>

    <p><strong>Customer Name:</strong> <?php echo $fullName; ?></p>
    <p><strong>Customer Type:</strong> <?php echo $membership; ?></p>

    <h3>Products Purchased</h3>
    <p><?php echo $p1Name; ?> - P<?php echo $p1UnitPrice; ?> x <?php echo $p1Qty; ?> = P<?php echo $p1Total; ?></p>
    <p><?php echo $p2Name; ?> - P<?php echo $p2UnitPrice; ?> x <?php echo $p2Qty; ?> = P<?php echo $p2Total; ?></p>
    <p><?php echo $p3Name; ?> - P<?php echo $p3UnitPrice; ?> x <?php echo $p3Qty; ?> = P<?php echo $p3Total; ?></p>

    <h3>Order Summary</h3>
    <p><strong>Total Items:</strong> <?php echo $itemsPurchased; ?></p>
    <p><strong>Subtotal:</strong> P<?php echo $subTotalAmount; ?></p>
    <p><strong>Discount (10%):</strong> P<?php echo $discountRegular; ?></p>
    <p><strong>Membership Discount (5%):</strong> P<?php echo $discountMember; ?></p>
    <p><strong>Shipping Fee:</strong> P<?php echo $shippingCost; ?></p>
    <p><strong>Final Amount:</strong> P<?php echo $totalToPay; ?></p>
</body>
</html>