<?php
// thankyou.php — place in ROOT directory
// Optionally include your site header:
// require_once 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Thank You | Aplexia Pharma</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f5f0ff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 16px;
    }
    .ty-card {
      background: #fff;
      border-radius: 16px;
      max-width: 500px;
      width: 100%;
      overflow: hidden;
      box-shadow: 0 8px 40px rgba(123,44,191,0.13);
      text-align: center;
    }
    .ty-header {
      background: linear-gradient(135deg, #9b1b1b);
      padding: 40px 30px 30px;
    }
    .ty-icon {
      width: 72px;
      height: 72px;
      background: rgba(255,255,255,0.15);
      border-radius: 50%;
      border: 3px solid rgba(255,255,255,0.4);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 18px;
    }
    .ty-icon svg { width: 36px; height: 36px; }
    .check-path {
      stroke-dasharray: 60;
      stroke-dashoffset: 60;
      animation: drawCheck 0.6s ease forwards 0.3s;
    }
    @keyframes drawCheck { to { stroke-dashoffset: 0; } }
    .ty-header h1 { color: #fff; font-size: 26px; font-weight: 700; margin-bottom: 8px; }
    .ty-header p  { color: #ffffff; font-size: 14px; line-height: 1.6; }
    .ty-body { padding: 32px 28px; }
    .ty-body p { font-size: 15px; color: #555; line-height: 1.7; margin-bottom: 22px; }
    .ty-callbox {
      background: #f9f5ff;
      border: 1px solid #e9d5ff;
      border-radius: 10px;
      padding: 16px 20px;
      margin-bottom: 26px;
    }
    .ty-callbox p  { font-size: 13px; color: #3a3939; margin: 0; }
    .ty-callbox strong { font-size: 17px; display: block; margin-top: 5px; }
    .ty-btn {
      display: inline-block;
      background: #2a7f49;
      color: #fff;
      text-decoration: none;
      padding: 13px 36px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
    }
    .ty-btn:hover { background: rgba(242, 242, 242, 0.58); color: #2a7f49; }
    .ty-footer {
      background: #fafafa;
      border-top: 1px solid #f0f0f0;
      padding: 14px 20px;
      font-size: 12px;
      color: #aaa;
    }
  </style>
</head>
<body>
  <div class="ty-card">
    <div class="ty-header">
      <div class="ty-icon">
        <svg viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path class="check-path" d="M10 26L20 36L40 16" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <h1>Thank You!</h1>
      <p>Your enquiry has been received successfully.</p>
    </div>
    <div class="ty-body">
      <p>
        Thank you for your interest in <strong>Aplexia Pharma </strong>.<br>
        Our team will review your enquiry and contact you within <strong>24–48 hours</strong>.
      </p>
      <div class="ty-callbox">
        <p>For urgent queries, call us directly:</p>
        <strong>+91 9996521362</strong>
      </div>
      <a href="index.php" class="ty-btn">&#8592; Back to Home</a>
    </div>
    <div class="ty-footer">Aplexia Pharma &mdash; Business inquiries only.</div>
  </div>
</body>
</html>