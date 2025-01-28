<?php
    include './src/path/database.php';
    $query = "SELECT * FROM orgs_user";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $organizations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    session_start();


    ?>
<style>
    .unique-tab-container {
        margin-top: 20px;
    }

    .unique-tab-btn {
        padding: 10px 20px;
        cursor: pointer;
        font-weight: bold;
        background-color: #f1f1f1;
        border: 1px solid #ccc;
        margin-right: 5px;
    }

    .unique-tab-btn.active {
        background-color: #007bff;
        color: white;
    }

    .unique-tab-content {
        padding: 20px;
        margin-top: 20px;
        border: 1px solid #ccc;
        border-top: none;
    }

    .unique-tab-pane {
        display: none;
    }

    .unique-tab-pane.active {
        display: block;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    th {
        background-color: #f4f4f4;
    }

    button {
        padding: 5px 10px;
        cursor: pointer;
    }
</style>

    
    <?php include './public/component/header.php'?>
        <div class="admin_container">
            <?php include './public/includes/sideBar-Admin.php' ?>
            <div class="admin_main">
                
            </div>
        </div>  

    

 <script src="./public/asset/js/function.js"></script>
        
<script>
     const tabs = document.querySelectorAll('.unique-tab-btn');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const tabId = tab.getAttribute('data-tab');
            
            // Remove active class from all tabs and panes
            document.querySelectorAll('.unique-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.unique-tab-pane').forEach(pane => pane.classList.remove('active'));
            
            // Add active class to the clicked tab and its content
            tab.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });
</script>