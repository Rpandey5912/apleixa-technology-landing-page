<?php
// process_queue_manual.php - Run this manually to process pending emails
// Visit: http://localhost/Apply-Pharma-Franchise/process_queue_manual.php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/phpmailer/src/Exception.php';
require_once __DIR__ . '/includes/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/includes/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ob_start();
$messages = [];
$sent = 0;
$failed = 0;
$emailLogs = [];
$totalFound = 0;
$errorMsg = '';

try {
    $db = getDB();

    $stmt = $db->prepare("
        SELECT * FROM email_queue 
        WHERE status = 'pending' 
        ORDER BY created_at ASC 
        LIMIT 10
    ");
    $stmt->execute();
    $emails = $stmt->fetchAll();

    $totalFound = count($emails);

    if (!empty($emails)) {
        foreach ($emails as $email) {
            $log = [
                'id'      => $email['id'],
                'to'      => $email['to_email'],
                'subject' => $email['subject'],
                'success' => false,
            ];

            $result = sendEmail($email);
            $log['success'] = $result;

            if ($result) $sent++;
            else $failed++;

            $emailLogs[] = $log;
        }
    }
} catch (Exception $e) {
    $errorMsg = $e->getMessage();
}

function sendEmail($emailData) {
    $db = getDB();
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@gmail.com';  // CHANGE THIS
        $mail->Password   = 'your-app-password';     // CHANGE THIS
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('your-email@gmail.com', 'Aplexia Pharma'); // CHANGE THIS
        $mail->addAddress($emailData['to_email']);
        $mail->isHTML(true);
        $mail->Subject = $emailData['subject'];
        $mail->Body    = $emailData['body'];
        $mail->AltBody = strip_tags($emailData['body']);

        $mail->send();

        $update = $db->prepare("UPDATE email_queue SET status = 'sent', sent_at = NOW() WHERE id = :id");
        $update->execute([':id' => $emailData['id']]);

        return true;

    } catch (Exception $e) {
        $update = $db->prepare("UPDATE email_queue SET status = 'failed', error_log = :error WHERE id = :id");
        $update->execute([':error' => $mail->ErrorInfo, ':id' => $emailData['id']]);

        return false;
    }
}

ob_end_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Email Queue Processor — Aplexia Pharma</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet"/>
    <style>
        :root {
            --bg:        #0b0f1a;
            --surface:   #111827;
            --border:    #1f2d45;
            --accent:    #00d4ff;
            --accent2:   #7c3aed;
            --green:     #10b981;
            --red:       #ef4444;
            --muted:     #4b6080;
            --text:      #e2eaf6;
            --text-dim:  #7a90b0;
            --radius:    14px;
            --mono:      'DM Mono', monospace;
            --sans:      'Syne', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--sans);
            min-height: 100vh;
            padding: 40px 20px 80px;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient glow */
        body::before {
            content: '';
            position: fixed;
            top: -200px; left: 50%;
            transform: translateX(-50%);
            width: 700px; height: 500px;
            background: radial-gradient(ellipse at center, rgba(0,212,255,.07) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            max-width: 780px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* ── Header ── */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            animation: fadeDown .5s ease both;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--accent2), var(--accent));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            box-shadow: 0 0 20px rgba(0,212,255,.25);
        }

        .brand-text h1 {
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: -.02em;
            line-height: 1;
        }

        .brand-text p {
            font-size: .72rem;
            color: var(--text-dim);
            font-family: var(--mono);
            margin-top: 2px;
        }

        .badge-time {
            font-family: var(--mono);
            font-size: .72rem;
            color: var(--text-dim);
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 6px 14px;
            border-radius: 999px;
        }

        /* ── Stats Row ── */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 28px;
            animation: fadeUp .5s .1s ease both;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 20px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
        }

        .stat-card.total::after  { background: linear-gradient(90deg, var(--accent2), var(--accent)); }
        .stat-card.success::after { background: var(--green); }
        .stat-card.fail::after    { background: var(--red); }

        .stat-label {
            font-size: .7rem;
            font-family: var(--mono);
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -.04em;
        }

        .stat-card.total .stat-value   { color: var(--accent); }
        .stat-card.success .stat-value { color: var(--green); }
        .stat-card.fail .stat-value    { color: var(--red); }

        /* ── Empty / Error States ── */
        .state-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 48px 24px;
            text-align: center;
            animation: fadeUp .5s .15s ease both;
        }

        .state-box .icon { font-size: 2.5rem; margin-bottom: 14px; }

        .state-box h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .state-box p {
            font-size: .85rem;
            font-family: var(--mono);
            color: var(--text-dim);
        }

        .state-box.error { border-color: rgba(239,68,68,.3); }
        .state-box.error .icon { filter: grayscale(0); }

        .error-code {
            margin-top: 14px;
            font-family: var(--mono);
            font-size: .78rem;
            color: var(--red);
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.2);
            border-radius: 8px;
            padding: 10px 16px;
            word-break: break-all;
        }

        /* ── Log Table ── */
        .log-section {
            animation: fadeUp .5s .2s ease both;
        }

        .section-title {
            font-size: .7rem;
            font-family: var(--mono);
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: .12em;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .log-list { display: flex; flex-direction: column; gap: 10px; }

        .log-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 20px;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 16px;
            transition: border-color .2s;
        }

        .log-item:hover { border-color: var(--muted); }

        .log-item.success { border-left: 3px solid var(--green); }
        .log-item.fail    { border-left: 3px solid var(--red); }

        .log-id {
            font-family: var(--mono);
            font-size: .72rem;
            color: var(--text-dim);
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 4px 10px;
            white-space: nowrap;
        }

        .log-info { min-width: 0; }

        .log-subject {
            font-size: .9rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 3px;
        }

        .log-to {
            font-family: var(--mono);
            font-size: .72rem;
            color: var(--text-dim);
        }

        .status-pill {
            font-family: var(--mono);
            font-size: .68rem;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 999px;
            white-space: nowrap;
            letter-spacing: .05em;
        }

        .status-pill.ok {
            background: rgba(16,185,129,.12);
            color: var(--green);
            border: 1px solid rgba(16,185,129,.25);
        }

        .status-pill.err {
            background: rgba(239,68,68,.1);
            color: var(--red);
            border: 1px solid rgba(239,68,68,.2);
        }

        /* ── Reload button ── */
        .actions {
            margin-top: 30px;
            text-align: center;
            animation: fadeUp .5s .3s ease both;
        }

        .btn-reload {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--accent2), var(--accent));
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 28px;
            font-family: var(--sans);
            font-size: .88rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 24px rgba(0,212,255,.2);
            transition: transform .15s, box-shadow .15s;
        }

        .btn-reload:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0,212,255,.3);
        }

        /* ── Animations ── */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="wrapper">

    <!-- Header -->
    <div class="header">
        <div class="header-brand">
            <div class="brand-icon">📬</div>
            <div class="brand-text">
                <h1>Email Queue Processor</h1>
                <p>Aplexia Pharma · Mailer Service</p>
            </div>
        </div>
        <div class="badge-time"><?= date('d M Y, H:i:s') ?></div>
    </div>

    <?php if ($errorMsg): ?>
        <!-- Error State -->
        <div class="state-box error">
            <div class="icon">⚠️</div>
            <h3>Something went wrong</h3>
            <p>The processor encountered an error and could not continue.</p>
            <div class="error-code"><?= htmlspecialchars($errorMsg) ?></div>
        </div>

    <?php elseif ($totalFound === 0): ?>
        <!-- Empty State -->
        <div class="state-box">
            <div class="icon">✅</div>
            <h3>Queue is clear</h3>
            <p>No pending emails found in the queue right now.</p>
        </div>

    <?php else: ?>
        <!-- Stats -->
        <div class="stats">
            <div class="stat-card total">
                <div class="stat-label">Found</div>
                <div class="stat-value"><?= $totalFound ?></div>
            </div>
            <div class="stat-card success">
                <div class="stat-label">Sent</div>
                <div class="stat-value"><?= $sent ?></div>
            </div>
            <div class="stat-card fail">
                <div class="stat-label">Failed</div>
                <div class="stat-value"><?= $failed ?></div>
            </div>
        </div>

        <!-- Log Items -->
        <div class="log-section">
            <div class="section-title">Processing Log</div>
            <div class="log-list">
                <?php foreach ($emailLogs as $log): ?>
                <div class="log-item <?= $log['success'] ? 'success' : 'fail' ?>">
                    <span class="log-id">#<?= htmlspecialchars($log['id']) ?></span>
                    <div class="log-info">
                        <div class="log-subject"><?= htmlspecialchars($log['subject']) ?></div>
                        <div class="log-to">→ <?= htmlspecialchars($log['to']) ?></div>
                    </div>
                    <?php if ($log['success']): ?>
                        <span class="status-pill ok">✓ Sent</span>
                    <?php else: ?>
                        <span class="status-pill err">✗ Failed</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Reload -->
    <div class="actions">
        <a class="btn-reload" href="">
            <span>↺</span> Run Again
        </a>
    </div>

</div>
</body>
</html>