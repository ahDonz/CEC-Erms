<?php
   
   if (isset($_POST['submit'])) {
    $accountHandler = new AccountHandler($conn);
    $accountHandler->createAccount($_POST, $_FILES);

    // Retrieve messages
    $error_message = $accountHandler->getErrorMessage();
    $success_message = $accountHandler->getSuccessMessage();
}
?>
   <!-- Display messages properly -->
   <style>
    .error {
        color: #fff;
        background-color: #d9534f; /* Red */
        padding: 10px;
        border-radius: 5px;
        margin: 10px 0;
        text-align: center;
        font-weight: bold;
        position: absolute;
        top: 15px;
        left: 34%;
    }

    .success {
        color: #fff;
        background-color: #5cb85c; /* Green */
        padding: 10px;
        border-radius: 5px;
        margin: 10px 0;
        text-align: center;
        font-weight: bold;
        position: absolute;
        top: 15px;
        left: 34%;
    }
</style>
<?php if (!empty($error_message)): ?>
    <div class="error" id="error-message"><?php echo $error_message; ?></div>
<?php endif; ?>

<?php if (!empty($success_message)): ?>
    <div class="success" id="success-message"><?php echo $success_message; ?></div>
<?php endif; ?>


<div id="modal-createOrgs" class="modal-createOrgs">
    <div class="modal-content2">
        <h3>Create Organization</h3>
        <form method="POST" action="" enctype="multipart/form-data">
            <label for="account_username">Organization Name:</label><br>
            <input type="text" id="account_username" name="account_username" required><br><br>

            <label for="account_coordinator">Coordinator Name:</label><br>
            <input type="text" id="account_coordinator" name="account_coordinator" required><br><br>

            <label for="account_email">Email:</label><br>
            <input type="email" id="account_email" name="account_email" required><br><br>

            <label for="account_password">Password:</label><br>
            <input type="password" id="account_password" name="account_password" required><br><br>

            <label for="profile_image">Profile Image:</label><br>
            <input type="file" id="profile_image" name="profile_image" accept="image/*" required><br><br>

            <label for="orgs_department">Select Type:</label><br>
            <select id="orgs_department" name="role" required>
                <option value="" disabled selected>Select an option</option>
                <option value="orgs">Organization</option>
                <option value="dept">Department</option>
            </select><br><br>

            <div class="modalcreate-btn">
                <input type="submit" name="submit" value="Create Account">
                <button type="button" id="closeModalBtn" class="closeModalBtncreateAccount">Close</button>
            </div>
        </form>
    </div>
</div>






<script>
  document.addEventListener("DOMContentLoaded", function () {
    const openModalBtn = document.getElementById("openModalBtncreateAccount");
    const closeModalBtn = document.getElementById("closeModalBtncreateAccount");
    const modal = document.getElementById("modal-createOrgs");
    const modalContent = document.querySelector(".modal-content2");

    // Function to close the modal
    function closeModal() {
        modal.style.display = "none";
    }

    // Open modal when the button is clicked
    openModalBtn?.addEventListener("click", function () {
        modal.style.display = "flex"; // Ensures proper alignment
    });

    // Close modal when close button is clicked
    closeModalBtn?.addEventListener("click", function (event) {
        event.preventDefault(); // Prevent any unintended behavior
        closeModal();
    });

    // Close modal when clicking outside the modal content
    modal.addEventListener("click", function (event) {
        if (!modalContent.contains(event.target)) {
            closeModal();
        }
    });
});

setTimeout(function() {
        var errorMsg = document.getElementById("error-message");
        var successMsg = document.getElementById("success-message");

        if (errorMsg) {
            errorMsg.style.transition = "opacity 0.5s ease";
            errorMsg.style.opacity = "0";
            setTimeout(() => errorMsg.style.display = "none", 500);
        }

        if (successMsg) {
            successMsg.style.transition = "opacity 0.5s ease";
            successMsg.style.opacity = "0";
            setTimeout(() => successMsg.style.display = "none", 500);
        }
    }, 3000);

</script>