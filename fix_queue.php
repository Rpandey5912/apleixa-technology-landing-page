<?php
// fix_queue.php - One-click fix for all failed emails
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/phpmailer/src/Exception.php';
require_once __DIR__ . '/includes/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/includes/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ========== UPDATE THESE WITH YOUR WORKING CREDENTIALS ==========
$SMTP_EMAIL    = 'vmhoster5@gmail.com';
$SMTP_PASSWORD = 'vfhtbygdzaioxcuo'; // <-- PUT YOUR ACTUAL APP PASSWORD HERE
// =================================================================

ob_start();

$configError = false;
$errorMsg    = '';
$resetCount  = 0;
$total       = 0;
$sent        = 0;
$logs        = [];

if ($SMTP_PASSWORD === 'YOUR_APP_PASSWORD') {
    $configError = true;
} else {
    try {
        $db = getDB();

        $reset = $db->prepare("UPDATE email_queue SET status = 'pending', attempts = 0 WHERE status = 'failed'");
        $reset->execute();
        $resetCount = $reset->rowCount();

        $stmt = $db->prepare("SELECT * FROM email_queue WHERE status = 'pending' ORDER BY id ASC");
        $stmt->execute();
        $emails = $stmt->fetchAll();
        $total  = count($emails);

        foreach ($emails as $email) {
            $log = [
                'id'      => $email['id'],
                'to'      => $email['to_email'],
                'subject' => $email['subject'],
                'success' => false,
                'error'   => '',
            ];

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = $SMTP_EMAIL;
                $mail->Password   = $SMTP_PASSWORD;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom($SMTP_EMAIL, 'Aplexia Pharma');
                $mail->addAddress($email['to_email']);
                $mail->isHTML(true);
                $mail->Subject = $email['subject'];
                $mail->Body    = $email['body'];

                $mail->send();

                $db->prepare("UPDATE email_queue SET status = 'sent', sent_at = NOW() WHERE id = :id")
                   ->execute([':id' => $email['id']]);

                $log['success'] = true;
                $sent++;

            } catch (Exception $e) {
                $log['error'] = $mail->ErrorInfo;
            }

            $logs[] = $log;
        }

    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
    }
}

ob_end_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Fix Email Queue — Aplexia Pharma</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet"/>
    <style>
        :root {
            --bg:       #0b0f1a;
            --surface:  #111827;
            --border:   #1f2d45;
            --accent:   #00d4ff;
            --accent2:  #7c3aed;
            --green:    #10b981;
            --red:      #ef4444;
            --yellow:   #f59e0b;
            --muted:    #4b6080;
            --text:     #e2eaf6;
            --text-dim: #7a90b0;
            --radius:   14px;
            --mono:     'DM Mono', monospace;
            --sans:     'Syne', sans-serif;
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

        body::before {
            content: '';
            position: fixed;
            top: -180px; left: 50%;
            transform: translateX(-50%);
            width: 700px; height: 500px;
            background: radial-gradient(ellipse, rgba(124,58,237,.07) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            max-width: 780px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 36px;
            animation: fadeDown .45s ease both;
        }

        .header-brand { display: flex; align-items: center; gap: 14px; }

        .brand-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--red), var(--accent2));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            box-shadow: 0 0 22px rgba(239,68,68,.22);
        }

        .brand-text h1 { font-size: 1.2rem; font-weight: 800; letter-spacing: -.02em; }
        .brand-text p  { font-size: .72rem; color: var(--text-dim); font-family: var(--mono); margin-top: 2px; }

        .badge-time {
            font-family: var(--mono);
            font-size: .72rem;
            color: var(--text-dim);
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 6px 14px;
            border-radius: 999px;
        }

        /* Config Warning */
        .config-warn {
            background: rgba(245,158,11,.06);
            border: 1px solid rgba(245,158,11,.25);
            border-left: 3px solid var(--yellow);
            border-radius: var(--radius);
            padding: 24px 22px;
            animation: fadeUp .45s .1s ease both;
        }

        .config-warn .warn-title {
            display: flex; align-items: center; gap: 10px;
            font-size: 1rem; font-weight: 700; color: var(--yellow);
            margin-bottom: 10px;
        }

        .config-warn p {
            font-size: .84rem; font-family: var(--mono);
            color: var(--text-dim); line-height: 1.6;
        }

        .config-warn a {
            color: var(--accent); text-decoration: underline;
        }

        /* Error box */
        .err-box {
            background: rgba(239,68,68,.06);
            border: 1px solid rgba(239,68,68,.22);
            border-left: 3px solid var(--red);
            border-radius: var(--radius);
            padding: 20px 22px;
            font-family: var(--mono);
            font-size: .82rem;
            color: var(--red);
            animation: fadeUp .45s .1s ease both;
            word-break: break-all;
        }

        /* Reset notice */
        .reset-notice {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(124,58,237,.08);
            border: 1px solid rgba(124,58,237,.22);
            border-radius: var(--radius);
            padding: 14px 18px;
            margin-bottom: 20px;
            font-family: var(--mono);
            font-size: .8rem;
            color: #c4b5fd;
            animation: fadeUp .45s .08s ease both;
        }

        .reset-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--accent2);
            box-shadow: 0 0 8px var(--accent2);
            flex-shrink: 0;
        }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 26px;
            animation: fadeUp .45s .12s ease both;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
        }

        .stat-card.total::after   { background: linear-gradient(90deg, var(--accent2), var(--accent)); }
        .stat-card.success::after { background: var(--green); }
        .stat-card.fail::after    { background: var(--red); }

        .stat-label { font-size: .68rem; font-family: var(--mono); color: var(--text-dim); text-transform: uppercase; letter-spacing: .1em; margin-bottom: 8px; }
        .stat-value { font-size: 2.2rem; font-weight: 800; letter-spacing: -.04em; line-height: 1; }

        .stat-card.total .stat-value   { color: var(--accent); }
        .stat-card.success .stat-value { color: var(--green); }
        .stat-card.fail .stat-value    { color: var(--red); }

        /* Empty */
        .empty {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 48px 24px;
            text-align: center;
            animation: fadeUp .45s .1s ease both;
        }

        .empty .icon { font-size: 2.4rem; margin-bottom: 14px; }
        .empty h3    { font-size: 1.05rem; font-weight: 700; margin-bottom: 6px; }
        .empty p     { font-size: .82rem; font-family: var(--mono); color: var(--text-dim); }

        /* Log */
        .section-title {
            font-size: .68rem;
            font-family: var(--mono);
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: .12em;
            margin-bottom: 12px;
            display: flex; align-items: center; gap: 8px;
            animation: fadeUp .45s .18s ease both;
        }

        .section-title::after {
            content: ''; flex: 1;
            height: 1px; background: var(--border);
        }

        .log-list {
            display: flex; flex-direction: column; gap: 10px;
            animation: fadeUp .45s .2s ease both;
        }

        .log-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 18px;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 14px;
            transition: border-color .2s;
        }

        .log-item:hover { border-color: var(--muted); }
        .log-item.success { border-left: 3px solid var(--green); }
        .log-item.fail    { border-left: 3px solid var(--red); }

        .log-id {
            font-family: var(--mono);
            font-size: .7rem;
            color: var(--text-dim);
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 4px 10px;
            white-space: nowrap;
        }

        .log-info { min-width: 0; }

        .log-subject {
            font-size: .88rem; font-weight: 600;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            margin-bottom: 2px;
        }

        .log-to    { font-family: var(--mono); font-size: .7rem; color: var(--text-dim); }
        .log-error { font-family: var(--mono); font-size: .68rem; color: var(--red); margin-top: 3px; }

        .status-pill {
            font-family: var(--mono); font-size: .67rem;
            padding: 4px 12px; border-radius: 999px;
            white-space: nowrap; letter-spacing: .05em;
        }

        .status-pill.ok  { background: rgba(16,185,129,.1); color: var(--green); border: 1px solid rgba(16,185,129,.22); }
        .status-pill.err { background: rgba(239,68,68,.1);  color: var(--red);   border: 1px solid rgba(239,68,68,.22); }

        /* Actions */
        .actions {
            margin-top: 28px;
            text-align: center;
            animation: fadeUp .45s .28s ease both;
        }

        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            border: none; border-radius: 10px;
            padding: 12px 28px;
            font-family: var(--sans); font-size: .88rem; font-weight: 700;
            cursor: pointer; text-decoration: none;
            transition: transform .15s, box-shadow .15s;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn-primary {
            background: linear-gradient(135deg, var(--red), var(--accent2));
            color: #fff;
            box-shadow: 0 4px 20px rgba(239,68,68,.2);
        }

        .btn-primary:hover { box-shadow: 0 8px 28px rgba(239,68,68,.32); }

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
            <div class="brand-icon">🔧</div>
            <div class="brand-text">
                <h1>Fix Email Queue</h1>
                <p>Aplexia Pharma · Retry Engine</p>
            </div>
        </div>
        <div class="badge-time"><?= date('d M Y, H:i:s') ?></div>
    </div>

    <?php if ($configError): ?>
        <!-- Config warning -->
        <div class="config-warn">
            <div class="warn-title">⚠ SMTP Password Not Configured</div>
            <p>
                Please open <code>fix_queue.php</code> and replace <code>YOUR_APP_PASSWORD</code>
                with your actual Gmail App Password before running this tool.<br><br>
                Get yours at:
                <a href="https://myaccount.google.com/apppasswords" target="_blank">
                    myaccount.google.com/apppasswords
                </a>
            </p>
        </div>

    <?php elseif ($errorMsg): ?>
        <div class="err-box">⚠ <?= htmlspecialchars($errorMsg) ?></div>

    <?php elseif ($total === 0): ?>
        <!-- Empty state -->
        <div class="empty">
            <div class="icon">✅</div>
            <h3>Nothing to fix</h3>
            <p>No pending or failed emails found in the queue.</p>
        </div>

    <?php else: ?>

        <?php if ($resetCount > 0): ?>
        <div class="reset-notice">
            <span class="reset-dot"></span>
            <?= $resetCount ?> failed email<?= $resetCount > 1 ? 's' : '' ?> reset to <strong>pending</strong> and queued for retry.
        </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card total">
                <div class="stat-label">Processed</div>
                <div class="stat-value"><?= $total ?></div>
            </div>
            <div class="stat-card success">
                <div class="stat-label">Sent</div>
                <div class="stat-value"><?= $sent ?></div>
            </div>
            <div class="stat-card fail">
                <div class="stat-label">Failed</div>
                <div class="stat-value"><?= $total - $sent ?></div>
            </div>
        </div>

        <!-- Logs -->
        <div class="section-title">Delivery Log</div>
        <div class="log-list">
            <?php foreach ($logs as $log): ?>
            <div class="log-item <?= $log['success'] ? 'success' : 'fail' ?>">
                <span class="log-id">#<?= htmlspecialchars($log['id']) ?></span>
                <div class="log-info">
                    <div class="log-subject"><?= htmlspecialchars($log['subject']) ?></div>
                    <div class="log-to">→ <?= htmlspecialchars($log['to']) ?></div>
                    <?php if (!$log['success'] && $log['error']): ?>
                        <div class="log-error">✗ <?= htmlspecialchars($log['error']) ?></div>
                    <?php endif; ?>
                </div>
                <?php if ($log['success']): ?>
                    <span class="status-pill ok">✓ Sent</span>
                <?php else: ?>
                    <span class="status-pill err">✗ Failed</span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

    <div class="actions">
        <a class="btn btn-primary" href="">↺ Run Again</a>
    </div>

</div>
</body>
</html>