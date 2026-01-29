<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

// Check if user has required role
function checkRole($required_role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $required_role) {
        if ($required_role === 'admin') {
            header('Location: ../customer/products.php');
        } else {
            header('Location: ../admin/index.php');
        }
        exit();
    }
}
?>
