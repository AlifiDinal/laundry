<?php
    include '../../../config/connections.php';
    include '../../../config/escapeString.php';

function logActivity($connect, $user_id, $aktivitas, $keterangan = '') {
    $ip    = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $stmt = $connect->prepare("INSERT INTO aktivitas_users 
        (user_id, aktivitas, keterangan, ip_address, users_agent, created_at) 
        VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("issss", $user_id, $aktivitas, $keterangan, $ip, $agent);
    $stmt->execute();
    $stmt->close();
}


?>