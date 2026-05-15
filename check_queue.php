<?php
// check_queue.php - Check queue status
require_once 'includes/db.php';

echo "<h2>Email Queue Status</h2>";

try {
    $db = getDB();
    
    // Count by status
    $stmt = $db->query("
        SELECT status, COUNT(*) as count 
        FROM email_queue 
        GROUP BY status
    ");
    $stats = $stmt->fetchAll();
    
    echo "<h3>Summary:</h3>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>Status</th><th>Count</th></tr>";
    foreach ($stats as $stat) {
        $color = $stat['status'] == 'sent' ? 'green' : ($stat['status'] == 'pending' ? 'orange' : 'red');
        echo "<tr>";
        echo "<td style='color:$color'><strong>{$stat['status']}</strong></td>";
        echo "<td>{$stat['count']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Show pending emails
    $stmt = $db->query("
        SELECT * FROM email_queue 
        WHERE status = 'pending' 
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $pending = $stmt->fetchAll();
    
    if (count($pending) > 0) {
        echo "<h3>Pending Emails:</h3>";
        echo "<table border='1' cellpadding='8'>";
        echo "<tr><th>ID</th><th>To</th><th>Subject</th><th>Created</th></tr>";
        foreach ($pending as $p) {
            echo "<tr>";
            echo "<td>{$p['id']}</td>";
            echo "<td>{$p['to_email']}</td>";
            echo "<td>{$p['subject']}</td>";
            echo "<td>{$p['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<p><a href='process_queue_manual.php'>Process Queue Now</a></p>";
    }
    
    // Show recent sent emails
    $stmt = $db->query("
        SELECT * FROM email_queue 
        WHERE status = 'sent' 
        ORDER BY sent_at DESC 
        LIMIT 5
    ");
    $sent = $stmt->fetchAll();
    
    if (count($sent) > 0) {
        echo "<h3>Recent Sent Emails:</h3>";
        echo "<table border='1' cellpadding='8'>";
        echo "<tr><th>ID</th><th>To</th><th>Subject</th><th>Sent At</th></tr>";
        foreach ($sent as $s) {
            echo "<tr>";
            echo "<td>{$s['id']}</td>";
            echo "<td>{$s['to_email']}</td>";
            echo "<td>{$s['subject']}</td>";
            echo "<td>{$s['sent_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>