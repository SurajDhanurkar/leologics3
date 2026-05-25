<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize input data
    $name = filter_var(trim($_POST["name"] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $designation = filter_var(trim($_POST["designation"] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $product_type = filter_var(trim($_POST["product-type"] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $details = filter_var(trim($_POST["details"] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // 2. Simple Validation
    if (empty($name) || empty($designation) || empty($product_type) || empty($details)) {
        echo json_encode(["status" => "error", "message" => "Please fill out all required fields."]);
        exit;
    }

    // 3. Setup Email Parameters
    $to = "kawaljeet@leologics.com"; 
    $subject = "New Leo Logics Web Inquiry: " . ucfirst($product_type);
    
    // HTML Email Body Layout
    $message = "
    <html>
    <head>
        <title>New Website Inquiry</title>
    </head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
        <div style='max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;'>
            <div style='background-color: #2563eb; color: #fff; padding: 20px; text-align: center;'>
                <h2>Leo Logics Services - Inquiry Details</h2>
            </div>
            <div style='padding: 20px;'>
                <p><strong>Name:</strong> {$name}</p>
                <p><strong>Designation:</strong> {$designation}</p>
                <p><strong>Product Division Selected:</strong> " . ucfirst($product_type) . "</p>
                <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                <p><strong>Inquiry Details:</strong></p>
                <p style='background-color: #f8fafc; padding: 15px; border-radius: 6px; white-space: pre-wrap;'>{$details}</p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Email Headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: webmaster@leologics.com" . "\r\n"; // Ensure this matches an authorized domain email

    // 4. Send Email
    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(["status" => "success", "message" => "Thank you! Your inquiry has been sent successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Server error: Unable to send email at this moment."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request Method."]);
}
?>