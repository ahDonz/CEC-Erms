<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'login';

$pages = [
    'login' => ['file' => 'src/users/login.php', 'title' => 'Login'],
    'logout' => ['file' => 'src/users/logout.php', 'title' => 'Logout'],
    'admin' => ['file' => 'src/views/admin/adminPage.php', 'title' => 'Admin Page'],
    'orgsList' => ['file' => 'src/views/admin/adminOrgsList.php', 'title' => 'Admin Orgs List'],
    'adminManagement' => ['file' => 'src/views/admin/adminManagement.php', 'title' => 'Admin Management'],
    'orgsDetails' => ['file' => 'src/views/admin/adminOrgsDetails.php', 'title' => 'Admin Orgs Details'],
    'EventManagement' => ['file' => 'src/views/admin/adminViewDetails.php', 'title' => 'Admin Orgs Details'],
    'addRequestAdmin' => ['file' => 'src/views/admin/adminRequestForm.php', 'title' => 'Admin request Form'],
    
    // organization -routers
    'organization' => ['file' => 'src/views/orgs/organization.php', 'title' => 'Organization Page'],
    'requestEvent' => ['file' => 'src/views/orgs/orgs-requestEvent.php', 'title' => 'requestEvent Page'],
    'Account' => ['file' => 'src/views/orgs/orgs-account.php', 'title' => 'Account Page'],
    'addMember' => ['file' => 'src/views/orgs/orgs-addMember.php', 'title' => 'addMember Page'],
    'UpdateAccount' => ['file' => 'src/views/orgs/orgs-UpdateAccount.php', 'title' => 'UpdateAccount Page'],
    'addPosition' => ['file' => 'src/views/orgs/orgs-addPosition.php', 'title' => 'addPosition Page'],
    'addRequest' => ['file' => 'src/views/orgs/orgsRequestPage.php', 'title' => 'addRequest Page'],
    'viewRequest' => ['file' => 'src/views/orgs/orgs-viewRequest.php', 'title' => 'viewRequest Page']

];

if (array_key_exists($page, $pages)) {
    $title = $pages[$page]['title'];
    include $pages[$page]['file'];
} else {
    $title = '404 Not Found';
    echo "404 Not Found";
}
?>
