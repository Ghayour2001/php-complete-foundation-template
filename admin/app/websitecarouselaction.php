<?php
include_once("restricted.php");
// Collect POST data (arrays if multiple slides)
$id           = $_POST['id'] ?? []; 
$titles       = $_POST['title'] ?? [];
$button_text  = $_POST['button_text'] ?? [];
$ordering     = $_POST['ordering'] ?? []; 

foreach ($titles as $index => $title) 
{
    $cid = $id[$index] ?? ''; // existing carousel ID

    // Handle image upload
    $filename = $_POST['old_image'][$index] ?? ''; // default old image
    
    if (isset($_FILES['carouselimage']['name'][$index]) && !empty($_FILES['carouselimage']['name'][$index])) 
    {
        $targetDir  =   $_SESSION['websiteupload_path'] . '/carousels/';
        if (!file_exists($targetDir)) 
        {
            mkdir($targetDir, 0777, true);
        }

        $originalName = $_FILES['carouselimage']['name'][$index];
        $tmpName      = $_FILES['carouselimage']['tmp_name'][$index];
        $ext          = pathinfo($originalName, PATHINFO_EXTENSION);

        // unique file name
        $filename = time() . "_" . uniqid() . "." . $ext;

        if (move_uploaded_file($tmpName, $targetDir . $filename)) 
        {
            // ✅ File uploaded successfully
        } 
        else 
        {
            // ❌ fallback to old image if upload failed
            $filename = $_POST['old_image'][$index] ?? '';
        }
    }

    // DB fields
    $fields = ['title', 'carouselimage', 'button_text', 'ordering'];
    $values = [
        $title,
        $filename,
        $button_text[$index] ?? '',
        $ordering[$index] ?? 0,
    ];

    if (!empty($cid)) {
        // Update existing
        $AccessDB->updateRecord(
            'tblcarousel',
            $fields,
            $values,
            "pkcarouselid = :id",
            ['id' => $cid]
        );
    } else {
        // Insert new
        $fields[] = 'created_by';
        $values[] = $addressbookid;

        $AccessDB->insertRecord('tblcarousel', $fields, $values);
    }
}


msg(2, "Carousel slides saved successfully");
?>
