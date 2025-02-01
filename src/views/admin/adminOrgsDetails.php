<?php
include './src/path/database.php';

// Start session to manage user data
session_start();

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
  header("Location: router.php?page=login");
  exit();
}

// Get the user's role
$userRole = $_SESSION['role'];

// Fetch organization data
$query = "SELECT * FROM orgs_user";
$stmt = $conn->prepare($query);
$stmt->execute();
$organizations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<?php include  './public/component/header.php'?>
  <div class="admin_container">
     <?php  include './public/includes/sideBar-Admin.php' ?>
    <div class="admin_main">
            <div class="orgs_details_main">
                <div class="orgs_account">
                    <div class="orgs_profile">
                        <div class="profile-img">
                            <img src="./public/asset/img/default.png" alt="">
                        </div>
                        <div class="profile-details">
                            <div class="profile_name">
                                <div class="details">
                                    <h2>teacher name</h2>
                                    <p>cte instructor</p>
                                    <p>phone number</p>
                                    <p>email</p>
                                </div>
                                <button class="editProfile">edit profile</button>
                            </div>

                        </div>
                    </div>
                    <div class="orgs_msg">
                    <div class="orgs_profileDisplay" style="display: none;" >
                      <div class="profile-img">
                        <img src="./public/asset//img//default.png" alt="">
                        </div>
                        <div class="edit-profiles" >
                            <form action="">
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <input type="submit">
                            </form>
                        </div>
                    </div>
                        <div class="mvg" >
                            <h3>mission</h3>
                            <div class="mission">
                            </div>
                            <h3>vision</h3>
                            <div class="vision">
                            </div>
                            <h3>goal</h3>
                            <div class="goal">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="orgs_details">
                    <div class="orgs_header">
                        <img src="./public/asset/img/default.png" alt="">
                        <h2>organization_name</h2>
                    </div>
                    <div class="event-list">
                        <div class="event-title">
                            <h2>event list</h2>
                            <button>add </button>
                        </div>
                        <div class="list">
                            <div class="list-event">
                                <div class="date">
                                    <h2>22</h2>
                                    <p>dec</p>
                                </div>
                                <div class="event"> organizaton_event</div>

                            </div>
                            <div class="list-event">
                                <div class="date">
                                    <h2>22</h2>
                                    <p>dec</p>
                                </div>
                                <div class="event"> organizaton_event</div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
      </div>
      
  </div>
 <script>
     const editProfile = document.querySelector('.editProfile');
    const orgsDetails = document.querySelector('.mvg');
    const profileDisplay = document.querySelector('.orgs_profileDisplay');

    editProfile.addEventListener('click', () => {
        if (orgsDetails) {
            orgsDetails.remove(); // Removes the .orgs_msg container
            profileDisplay.style.display = 'flex'; // Shows the new container
        }
    });
</script>