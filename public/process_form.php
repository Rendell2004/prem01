<?php
// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check the honeypot field. If it's not empty, it's a bot.
    if (!empty($_POST['honeypot_field'])) {
        // Silently discard the submission and exit.
        exit("Invalid submission. Goodbye.");
    }

    // Sanitize and collect form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $user_message = htmlspecialchars(trim($_POST['message']));
    
    // Validate the input
    if (empty($name) || empty($email) || empty($user_message)) {
        // Handle validation errors by displaying an error message
        exit("Please fill in all the required fields.");
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Handle invalid email format
        exit("Please enter a valid email address.");
    } else {
        // Recipient email address
        $to = "your_email@example.com"; // 📧 Replace with your actual email address 📧
        $subject = "New Contact Form Submission from " . $name;
        
        // Build the email body
        $email_body = "You have received a new message from your website contact form.\n\n";
        $email_body .= "Name: " . $name . "\n";
        $email_body .= "Email: " . $email . "\n";
        $email_body .= "Message:\n" . $user_message . "\n";
        
        // Set up email headers
        $headers = "From: " . $email . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-type: text/plain; charset=UTF-8\r\n";
        
        // Send the email
        if (mail($to, $subject, $email_body, $headers)) {
            echo "Thank you for contacting us! Your message has been sent successfully.";
        } else {
            echo "Oops! Something went wrong and we couldn't send your message.";
        }
    }
} else {
    // If someone tries to access this file directly, redirect them to the form.
    header("Location: contact_form.html");
    exit;
}
?>