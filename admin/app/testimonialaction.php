<?php
include_once("restricted.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') 
{
    msg(4, "Invalid request");
    exit;
}
// dump($_POST,1);
// Sanitize left side fields
$id          = $_POST['id'] ?? null;
$subtitle    = htmlspecialchars(trim($_POST['subtitle'] ?? ''));
$title       = htmlspecialchars(trim($_POST['title'] ?? ''));
$description = htmlspecialchars(trim($_POST['description'] ?? ''));
$button_text = htmlspecialchars(trim($_POST['button_text'] ?? ''));
$button_link = htmlspecialchars(trim($_POST['button_link'] ?? ''));

// Testimonials repeater
$testimonials = $_POST['testimonials'] ?? [];
$uploadDir = $_SESSION['websiteupload_path'].'/testimonials/';
$testimonialData = [];

// Make sure upload directory exists and has trailing slash
$uploadDir = rtrim($uploadDir, '/\\') . '/';
if (!is_dir($uploadDir)) 
{
    mkdir($uploadDir, 0777, true);
}

foreach ($testimonials as $index => $t) 
{
    
    $name       = htmlspecialchars(trim($t['name'] ?? ''));
    $profession = htmlspecialchars(trim($t['profession'] ?? ''));
    $feedback   = htmlspecialchars(trim($t['feedback'] ?? ''));
    $oldImage   = $t['oldimage'] ?? '';

    $imageName  = $oldImage;

    // Handle uploaded image
    if (
        isset($_FILES['testimonials']['name'][$index]['image']) &&
        $_FILES['testimonials']['name'][$index]['image'] !== ''
    ) {
        $tmpName  = $_FILES['testimonials']['tmp_name'][$index]['image'];
        $ext      = pathinfo($_FILES['testimonials']['name'][$index]['image'], PATHINFO_EXTENSION);
        $imageName = uniqid('testimonial_') . '.' . $ext;

        // Move file to upload dir
        if (is_uploaded_file($tmpName)) 
        {
            if (!move_uploaded_file($tmpName, $uploadDir . $imageName)) 
            {
                // Fallback in case move fails
               // error_log("Failed to move uploaded file: $tmpName to $uploadDir$imageName");
                $imageName = $oldImage; // keep old image instead of breaking
            }
        }
    }

    $testimonialData[] = [
        'name'       => $name,
        'profession' => $profession,
        'feedback'   => $feedback,
        'image'      => $imageName,
    ];
}


// Prepare data for insert/update
$fields = ['subtitle', 'title', 'description', 'button_text', 'button_link', 'testimonials'];
$values = [$subtitle, $title, $description, $button_text, $button_link, json_encode($testimonialData)];

// Insert or update
if (!empty($id)) 
{
    $AccessDB->updateRecord('tbltestimonials', $fields, $values, "id=:id", ['id' => $id]);
} 
else 
{
    $AccessDB->insertRecord('tbltestimonials', $fields, $values);
}

msg(2, "Testimonial section saved successfully");
?>
