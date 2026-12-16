error_reporting(E_ALL);
ini_set('display_errors', 1);


<?php
// Load PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// Get form data safely
$name     = $_POST['name'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$address  = $_POST['address'] ?? '';
$subject  = $_POST['subject'] ?? 'New Order';
$message  = $_POST['message'] ?? '';
$items    = $_POST['items'] ?? [];

if (empty($email) || empty($name)) {
    exit("Name and email are required.");
}

// Build order summary from selected items
$orderSummary = "";
foreach ($items as $item => $qty) {
    $qty = (int)$qty;
    if ($qty > 0) {
        $orderSummary .= "$item x $qty\n";
    }
}

if (empty($orderSummary)) {
    exit("No items selected. Please select at least one item.");
}

// Email content
$emailBody = <<<EOT
Hello $name,

Thank you for placing your order with MyFastMeal.com!

===========================
ORDER SUMMARY:
===========================
$orderSummary
---------------------------
Name: $name
Email: $email
Phone: $phone
Address: $address

Message:
$message

We'll contact you shortly with delivery details.

Regards,  
MyFastMeal Team
EOT;

try {
    $mail = new PHPMailer(true);

    // SMTP configuration
    $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Add this before $mail->isSMTP();

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'achalughade857@gmail.com';         // 🔁 Your Gmail address
    $mail->Password   = 'tbpcmsnsrxaicvmg';            // 🔁 Gmail App Password (NOT your Gmail password)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;    // Or use STARTTLS if preferred
    $mail->Port       = 587;

    // Sender and recipient
    $mail->setFrom('achalughade857@gmail.com', 'MyFastMeal');
    $mail->addAddress($email, $name);  // Send to customer
    $mail->addReplyTo('achalughade857@gmail.com', 'MyFastMeal');

    // Optional: Send copy to yourself
    $mail->addBCC('achalughade857@gmail.com', 'Admin Copy');

    // Email content
    $mail->isHTML(false);
    $mail->Subject = "Order Confirmation - MyFastMeal";
    $mail->Body    = $emailBody;

    $mail->send();
    echo "<h2>✅ Order confirmed! A confirmation email has been sent to $email.</h2>";
} catch (Exception $e) {
    echo "<h2>❌ Email could not be sent. Error: {$mail->ErrorInfo}</h2>";
}
?>
