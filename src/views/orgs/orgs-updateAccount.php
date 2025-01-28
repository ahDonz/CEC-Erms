<?php
// Include necessary files
require_once './src/path/database.php';
require_once './src/controllers/OrgsData.php';

session_start();

if (!isset($_SESSION['account_email']) || $_SESSION['role'] !== 'orgs') {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];


include './public/component/header.php';
?>

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs_account_extension">
        <?php include './public/includes/account-header.php'?>
        <div class="orgs-update">
            
        </div>







        
    </div>
</div>
