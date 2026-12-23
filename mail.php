<?php

$name    = trim($_POST['username'] ?? '');
$email   = trim($_POST['email'] ?? '');
$Number  = trim($_POST['number'] ?? '');
$Message = trim($_POST['message'] ?? '');
$Company = trim($_POST['company'] ?? '');

$to = "taufik7getweb@gmail.com";
$subject = "Admin Notification | Signage And Design";

// Validate required fields
if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $Number === '' ||
    $Message === ''
) {
    exit("Please fill in all required fields correctly.");
}

// Email boundary
$boundary = md5(uniqid((string) mt_rand(), true));

// Email headers
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "From: Signage And Design <no-reply@signageanddesign.com>\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

// Email message
$body  = "--$boundary\r\n";
$body .= "Content-Type: text/html; charset=UTF-8\r\n";
$body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";

$body .= "<html><body>";
$body .= "<h2>New Website Enquiry</h2>";
$body .= "<p><strong>Email:</strong> " .
    htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>";
$body .= "<p><strong>Number:</strong> " .
    htmlspecialchars($Number, ENT_QUOTES, 'UTF-8') . "</p>";
$body .= "<p><strong>Username:</strong> " .
    htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</p>";
$body .= "<p><strong>Company:</strong> " .
    htmlspecialchars($Company, ENT_QUOTES, 'UTF-8') . "</p>";
$body .= "<p><strong>Message:</strong><br>" .
    nl2br(htmlspecialchars($Message, ENT_QUOTES, 'UTF-8')) . "</p>";
$body .= "</body></html>\r\n";

// Allowed attachment MIME types
$allowedTypes = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'image/jpeg',
    'image/png'
];

// Process optional attachment
if (
    isset($_FILES['attachment']) &&
    $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE
) {
    $file = $_FILES['attachment'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        exit("File upload failed. Please try again.");
    }

    // Maximum file size: 5 MB
    if ($file['size'] > 5 * 1024 * 1024) {
        exit("Attachment must be 5 MB or smaller.");
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        exit("Invalid uploaded file.");
    }

    // Verify actual MIME type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedTypes, true)) {
        exit("Invalid file type. Upload PDF, DOC, DOCX, XLS, XLSX, JPG, or PNG.");
    }

    $fileContent = file_get_contents($file['tmp_name']);

    // Sanitize attachment filename
    $fileName = preg_replace(
        '/[^A-Za-z0-9._-]/',
        '_',
        basename($file['name'])
    );

    // Attach file to email
    $body .= "--$boundary\r\n";
    $body .= "Content-Type: $mimeType; name=\"$fileName\"\r\n";
    $body .= "Content-Transfer-Encoding: base64\r\n";
    $body .= "Content-Disposition: attachment; filename=\"$fileName\"\r\n\r\n";
    $body .= chunk_split(base64_encode($fileContent));
    $body .= "\r\n";
}

// End email
$body .= "--$boundary--\r\n";

// Send email
$result = mail($to, $subject, $body, $headers);

if ($result) {
    echo '<script>alert("Mail sent successfully!");</script>';
    echo '<script>window.location.href="contact.php";</script>';
} else {
    http_response_code(500);
    echo "Unable to send email. Please try again later.";
}

?>
