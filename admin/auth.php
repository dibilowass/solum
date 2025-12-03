<?php
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../config/db.php';

function isAdminUser() {
    if (!isset($_SESSION['usuID'])) return false;

    $usuID = (int) $_SESSION['usuID'];

    try {
        $database = new Database();
        $conn = $database->getConnection();
        $stmt = $conn->prepare('SELECT 1 FROM admin_users WHERE usuID = :usuID LIMIT 1');
        $stmt->bindParam(':usuID', $usuID, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->fetch(PDO::FETCH_ASSOC)) return true;
    } catch (Exception $e) {
    }

   
    $adminList = [];
    $configFile = __DIR__ . '/../config/admins.php';
    if (file_exists($configFile)) {
        $adminList = include $configFile;
    }

    if (!empty($adminList)) {
        
        try {
            $database = new Database();
            $conn = $database->getConnection();
            $stmt = $conn->prepare('SELECT usuEmail FROM usuarios WHERE usuID = :usuID LIMIT 1');
            $stmt->bindParam(':usuID', $usuID, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && in_array($row['usuEmail'], $adminList)) return true;
        } catch (Exception $e) {
           
        }
    }

    return false;
}

function requireAdmin() {
    if (!isAdminUser()) {
        header('Location: /solum-tcc-main/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']) . '&admin_required=1');
        exit;
    }
}

?>