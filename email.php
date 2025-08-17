<?php
// Check if the form has been submitted
if (isset($_POST['sendEmail'])) {
    // Get the email address from the form input
    $to = $_POST['email']; // Recipient's email
    $subject = "Test Email from PHP";
    $message = "Hello, this is a test email sent when the button was clicked!";
    $headers = "From: eldhosebaby2002@gmail.com.com"; // Replace with your sender email

    // Send the email
    if (mail($to, $subject, $message, $headers)) {
        $response = "Email sent successfully to " . $to;
    } else {
        $response = "Failed to send the email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email</title>
</head>
<body>
    <h2>Send an Email</h2>

    <!-- Display response message if set -->
    <?php
    if (isset($response)) {
        echo "<p>$response</p>";
    }
    ?>

    <!-- Email form -->
    <form method="POST" action="">
        <input type="email" name="email" placeholder="Enter recipient's email" required>
        <button type="submit" name="sendEmail">Send Email</button>
    </form>
</body>
</html>
