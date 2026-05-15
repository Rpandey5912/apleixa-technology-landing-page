<?php
// submit_form.php - CLEAN VERSION (Queue Only - No Instant Emails)
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/includes/db.php';

// Get inputs
$name    = trim(strip_tags($_POST['your-name'] ?? ''));
$phone   = trim(strip_tags($_POST['your-phone'] ?? ''));
$email   = trim(strip_tags($_POST['your-email'] ?? ''));
$message = trim(strip_tags($_POST['your-message'] ?? ''));
$source  = trim(strip_tags($_POST['source_page'] ?? 'website'));

// Validation
$errors = [];
if (empty($name))  $errors[] = 'Please enter your name.';
if (empty($phone)) $errors[] = 'Please enter your phone number.';
if (empty($email)) $errors[] = 'Please enter your email address.';
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    $db = getDB();
    
    // Insert lead into database
    $stmt = $db->prepare("
        INSERT INTO contact_leads (name, phone, email, message, source, ip_address, created_at) 
        VALUES (:name, :phone, :email, :message, :source, :ip, NOW())
    ");
    
    $stmt->execute([
        ':name'    => $name,
        ':phone'   => $phone,
        ':email'   => $email,
        ':message' => $message,
        ':source'  => $source,
        ':ip'      => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ]);
    
    $leadId = $db->lastInsertId();
    
    // Build emails
    $adminBody = buildAdminEmail($name, $phone, $email, $message, $source);
    $userBody  = buildUserEmail($name);
    
    // Queue emails (NO instant sending)
    $stmt = $db->prepare("
        INSERT INTO email_queue (lead_id, to_email, subject, body, status, created_at) 
        VALUES (:lead_id, :to_email, :subject, :body, 'pending', NOW())
    ");
    
    $stmt->execute([
        ':lead_id'  => $leadId,
        ':to_email' => MAIL_TO,
        ':subject'  => "New Enquiry from {$name}",
        ':body'     => $adminBody
    ]);
    
    $stmt->execute([
        ':lead_id'  => $leadId,
        ':to_email' => $email,
        ':subject'  => "Thank you for contacting Aplexia Pharma",
        ':body'     => $userBody
    ]);
    
    // Return success IMMEDIATELY (no waiting for emails)
    echo json_encode([
        'success'  => true,
        'message'  => 'Thank you! We will contact you shortly.',
        'redirect' => SITE_URL . '/thankyou.php'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
exit;

// ============================================
// Email Builder Functions (CLEAN)
// ============================================

function buildAdminEmail($name, $phone, $email, $message, $source) {
    $name    = htmlspecialchars($name);
    $phone   = htmlspecialchars($phone);
    $email   = htmlspecialchars($email);
    $message = nl2br(htmlspecialchars($message));
    $source  = htmlspecialchars($source);
    $time    = date('d M Y, h:i A');
    
    return '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family:Arial,sans-serif;background:#f4f4f4;padding:20px;">
<table width="580" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:10px;overflow:hidden;margin:auto;">
    <tr>
        <td style="background:#7b2cbf;padding:20px 30px;">
            <h2 style="color:#fff;margin:0;">New Franchise Enquiry</h2>
            <p style="color:#e0c3f7;margin:6px 0 0;font-size:13px;">' . $time . ' | Source: ' . $source . '</p>
        </td>
    </tr>
    <tr>
        <td style="padding:24px 30px;">
            <p><strong>Name:</strong> ' . $name . '</p>
            <p><strong>Phone:</strong> ' . $phone . '</p>
            <p><strong>Email:</strong> ' . $email . '</p>
            <p><strong>Message:</strong><br>' . $message . '</p>
        </td>
    </tr>
    <tr>
        <td style="background:#f9f9f9;padding:14px 30px;text-align:center;">
            <p style="margin:0;font-size:12px;color:#aaa;">This is an automated notification from Aplexia Pharma website.</p>
        </td>
    </tr>
</table>
</body>
</html>';
}

function buildUserEmail($name) {
    $name = htmlspecialchars($name);
    
    return '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family:Arial,sans-serif;background:#f4f4f4;padding:20px;">
<table width="580" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:10px;overflow:hidden;margin:auto;">
    <tr>
        <td style="background:#7b2cbf;padding:30px;text-align:center;">
            <h1 style="color:#fff;margin:0;">Thank You, ' . $name . '!</h1>
            <p style="color:#e0c3f7;margin:10px 0 0;">We have received your enquiry.</p>
        </td>
    </tr>
    <tr>
        <td style="padding:30px;text-align:center;">
            <p style="font-size:15px;color:#444;line-height:1.7;">
                Thank you for your interest in <strong>Aplexia Pharma Franchise</strong>.<br>
                Our team will get back to you within <strong>24–48 hours</strong>.
            </p>
            <p style="font-size:14px;color:#777;margin-top:16px;">
                Urgent? Call us: <strong style="color:#7b2cbf;">9825965521 / 9824382041</strong>
            </p>
        </td>
    </tr>
    <tr>
        <td style="background:#f9f9f9;padding:14px 30px;text-align:center;">
            <p style="margin:0;font-size:12px;color:#aaa;">Aplexia Pharma &mdash; Business inquiries only.</p>
        </td>
    </tr>
</table>
</body>
</html>';
}
?>