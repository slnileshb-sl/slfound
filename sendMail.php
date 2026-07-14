<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    // Handle file upload
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
        $uploadDir = "uploads/"; // Make sure this folder exists and is writable
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['cv']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetFile)) {
            $cvPath = $targetFile;
        } else {
            die("Error uploading CV.");
        }
    } else {
        die("Please upload your CV.");
    }

    // Email settings
    $to = "careers@slfoundation.org"; // Change to your desired email
    $subject = "New Job Application from $name";
    $message = "
    <h2>New Application Received</h2>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Mobile:</strong> $mobile</p>
    <p><strong>CV:</strong> <a href='" . $_SERVER['HTTP_HOST'] . "/$cvPath'>Download CV</a></p>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: $email" . "\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo "Application submitted successfully!";
    } else {
        echo "Error sending email.";
    }
} else {
    echo "Invalid request.";
}
?>
