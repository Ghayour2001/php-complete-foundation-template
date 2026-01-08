<?php
@session_start();
require_once("settings.php");
require_once($_SESSION['library_path']."classes/unrestricted.php");
require_once($_SESSION['library_path'] . "/mpdf/vendor/autoload.php");

// ✅ Correct autoload path

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

/*--------------------------------------
  FINAL INVOICE PDF GENERATOR
--------------------------------------*/
function generateclientOrderPdf($data = '')
{
    global $companyPath, $AccessDB;

    $uploadPath = $_SESSION['upload_path'] . 'clientorder/';
    $uploadURL = $_SESSION['upload_url'] . 'clientorder/';
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    // Load invoice template
    ob_start();
    include($_SESSION['system_path'] . "/clientorderpdf.php");
    $html = ob_get_clean();

    // ✅ mPDF setup
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'default_font' => 'helvetica',
        'tempDir' => sys_get_temp_dir(),
    ]);

    $mpdf->WriteHTML($html);

    // ✅ Save file on server
    $pdfName = $data['orderreferenceid'] . "_" . $data['client_name'] . "_" . time() . ".pdf";
    $pdfFilePath = $uploadPath . $pdfName;
    $pdfFileURL = $uploadURL . $pdfName;
    $mpdf->Output($pdfFilePath, \Mpdf\Output\Destination::FILE);

    // ✅ Optional: show success message or return path
    if (file_exists($pdfFilePath)) 
    {
         // ✅ Return both filename and URL
        return [
                    "orderpdffilename" => $pdfName,
                    "orderpdffileurl" => $pdfFileURL
               ];
        //return $pdfName;
    } 
    else 
    {
         msg(4, "Failed to generate PDF!");
    }

    return $pdfName;
}




// /*--------------------------------------
//   GENERATE NEW INVOICE
// --------------------------------------*/
function generateNewClientOrder($clientOrderId)
{
    global $AccessDB;

    // dump($clientOrderId);
    // ✅ Validate order ID
    if (!is_numeric($clientOrderId) || $clientOrderId <= 0) 
    {
        msg(4, "Invalid client order ID!");
        return;
    }

    // 🔹 Fetch Order Data
    $order = $AccessDB->getRecords("tblclientorders", "*", "pkclientorderid = :oid", [":oid" => $clientOrderId])[0] ?? null;
    if (empty($order)) 
    {
        msg(4, "Order not found!");
        return;
    }


    // 🔹 Fetch Client Data
    $client = $AccessDB->getRecords("tblclients", "*", "pkclientid = :cid", [":cid" => $order['fkclientid']])[0] ?? null;
    if (empty($client)) 
    {
        msg(4, "Client not found!");
        return;
    }

    // 🔹 Fetch Order Items
    $items = $AccessDB->getRecords("tblclientorderitems", "*", "fkclientorderid = :oid", [":oid" => $clientOrderId]);

    $subtotal = 0;
    $order_items = [];
    foreach ($items as $item) 
    {
        $total = $item['quantity'] * $item['price'];
        $subtotal += $total;
        $order_items[] = [
            'product' => $item['productname'],
            'price' => number_format($item['price'], 2),
            'quantity' => $item['quantity'],
            'total' => number_format($total, 2),
        ];
    }

    // $tax = round($subtotal * 0.05, 2);
    $tax = 0;
    $shipping = 0;
    $total = $subtotal + $tax + $shipping;

    // 🔹 Website Settings
    $websitesettings = $AccessDB->getRecords('tblwebsitesettings', "*", "1 LIMIT 1");
    $websitesetting  = !empty($websitesettings) ? $websitesettings[0] : [];

    // 🔹 Prepare final data array
    $data = [
        'orderreferenceid' => $order['uid'],
        'order_date' => $order['orderdate'],
        'client_name' => $client['clientname'],
        'client_email' => $client['email'] ?? '',
        'client_phone' => $client['phone'] ?? '',
        'delivery_address' => $client['address'] ?? '',
        'order_items' => $order_items,
        'subtotal' => number_format($subtotal, 2),
        'tax' => number_format($tax, 2),
        'shipping' => number_format($shipping, 2),
        'total' => number_format($total, 2),
        'company_name_top' => $websitesetting['title'] ?? '',
        'company_address' => $websitesetting['address'] ?? '',
        'company_phone' => $websitesetting['phone'] ?? '',
        'company_email' => $websitesetting['email'] ?? '',
        'company_website' => $_SESSION['website_url'] ?? '',
        'logo_url' => $_SESSION['websiteupload_url']."logos/".$websitesetting['logo'],
        'current_year' => date('Y')
    ];

    // ✅ Generate and return PDF
    return generateclientOrderPdf($data);
}

