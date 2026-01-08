<?php
session_start();
include_once("restricted.php");

// FETCH ALL ORDERS WITH CLIENT & ITEMS
$orderData = $AccessDB->getRecords(
    "tblclientorders o
     JOIN tblclients c ON o.fkclientid = c.pkclientid
     JOIN tblclientorderitems i ON o.pkclientorderid = i.fkclientorderid",
    "o.pkclientorderid, 
     o.fkclientid, 
     o.orderdate, 
     o.uid AS orderUID,
     o.ordertotal, 
     o.orderstatus AS order_status,
     i.tblclientorderitemid, 
     i.productname, 
     i.quantity, 
     i.price, 
     i.subtotal,
     c.pkclientid, 
     c.clientname, 
     c.email, 
     c.phone, 
     c.address, 
     c.companyname",
    "1 ORDER BY o.pkclientorderid ASC"
);


$currentOrderId = null;
$orderTotalMap = [];
foreach ($orderData as $item) 
{
    $orderId = $item['pkclientorderid'];
    $subtotal = $item['subtotal']; // assuming subtotal is already quantity * price

    if (!isset($orderTotalMap[$orderId])) 
    {
        $orderTotalMap[$orderId] = 0;
    }
    $orderTotalMap[$orderId] += $subtotal;
}

// Step 2: Open CSV output and write header
header('Content-Type: text/csv; charset=utf-8');  
header("Content-Disposition: attachment; filename=orders_" . date("d-m-Y") . ".csv");  
$output = fopen('php://output', 'w');

fputcsv($output, [
    '#', // Sequence number column
    'Order ID', 'Order Date', 'Client Name', 'Company Name', 'Email', 'Phone', 'Address',
    'Product Name', 'Quantity', 'Price', 'Subtotal', 'Order Total', 'Order Status'
]);

// Step 3: Loop through orders to write CSV rows
$currentOrderId = null;
$sequenceNo = 1; // Initialize sequence number

foreach ($orderData as $index => $order) 
{
    // Map order status to capitalized string
    $orderStatus = strtolower($order['order_status']);
    $statusMap = [
                    'pending' => 'Pending',
                    'processing' => 'Processing',
                    'shipped' => 'Shipped',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled'
                ];
    $orderStatus    =   $statusMap[$orderStatus] ?? $order['order_status'];

    $orderId        =   $order['pkclientorderid'];
    $orderDate      =   $order['orderdate'];
    $clientName     =   $order['clientname'];
    $companyName    =   $order['companyname'];
    $email          =   $order['email'];
    $phone          =   $order['phone'];
    $address        =   $order['address'];

    $productName    =   $order['productname'];
    $quantity       =   $order['quantity'];
    $price          =   $order['price'];
    $subtotal       =   $order['subtotal'];
    $orderUID       =   $order['orderUID'];

    // Get order total from the map
    $orderTotal = isset($orderTotalMap[$orderId]) ? $orderTotalMap[$orderId] : '';

    // Blank fields for duplicate order items (except the first item)
    if ($currentOrderId === $orderId) 
    {
        $orderId    =   $orderDate = $clientName = $companyName = $email = $phone = $address = $orderTotal = $orderStatus = $seqDisplay  = $orderUID = '';
        
    } 
    else 
    {
        $currentOrderId =   $orderId;
        $seqDisplay      =   $sequenceNo++;
    }

    // Write CSV row with sequence number
    fputcsv($output, [
        $seqDisplay , 
        $orderUID,
        $orderDate,
        $clientName,
        $companyName,
        $email,
        $phone,
        $address,
        $productName,
        $quantity,
        $price,
        $subtotal,
        $orderTotal,
        $orderStatus
    ]);

    // Add empty row after last item of the order
    $nextIndex = $index + 1;
    if (!isset($orderData[$nextIndex]) || $orderData[$nextIndex]['pkclientorderid'] !== $currentOrderId) 
    {
        fputcsv($output, []);
    }
}

fclose($output);
exit;

?>