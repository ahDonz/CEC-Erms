<?php
   if (isset($_POST['submit'])) {
    $accountHandler = new AccountHandler($conn);
    $accountHandler->createAccount($_POST, $_FILES);

    // Retrieve messages
    $error_message = $accountHandler->getErrorMessage();
    $success_message = $accountHandler->getSuccessMessage();
}
?>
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
    
#modal-createOrgs {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    transition: opacity 0.3s ease;
    z-index: 1000;
}

/* Modal Content */
.modal-content2 {
    background: #fff;
    padding: 10px;
    width: 90%;
    top: 10px;
    border-radius: 12px;
    position: relative;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center; 
    animation: fadeIn 0.3s ease-out forwards;
}

/* Form columns */
.form-col {
    justify-content: center;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
}
 .form-row input{
    width: 100%;
    padding: 12px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    background-color: #fff;
    transition: all 0.3s ease-in-out;

}

/* Form row (for individual input fields) */
.form-row {
    margin-bottom: 15px;
    width: 100%;
    padding: 12px;

}

/* Form labels */
label {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

/* Input fields */
input[type="text"], input[type="email"], input[type="password"], input[type="file"], select {
    width: 100%;
    padding: 12px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    background-color: #fff;
    transition: all 0.3s ease-in-out;
}

/* Input focus effect */
input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus, select:focus {
    border-color: #007BFF;
    outline: none;
}

/* Button styling */
.modalcreate-btn input[type="submit"] {
    width: 100%;
    padding: 14px;
    font-size: 16px;
    color: #fff;
    background-color: #007BFF;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

/* Button hover effect */
.modalcreate-btn input[type="submit"]:hover {
    background-color: #0056b3;
}

/* File input */
input[type="file"] {
    padding: 0;
    background-color: #f5f5f5;
}




</style>
<?php if (!empty($error_message)): ?>
    <div class="error" id="error-message"><?php echo $error_message; ?></div>
<?php endif; ?>

<?php if (!empty($success_message)): ?>
    <div class="success" id="success-message"><?php echo $success_message; ?></div>
<?php endif; ?>

<style>



</style>

<div id="modal-createOrgs" class="modal-createOrgs">
    <div class="modal-content2">
        <h3>Create Organization</h3>
        <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-col">
            <div class="form-row">
                <label for="account_username">Organization Name:</label><br>
                <input type="text" id="account_username" name="account_username" required><br><br>
            </div>  
            <div class="form-row">
                <label for="account_coordinator">Coordinator Name:</label><br>
                <input type="text" id="account_coordinator" name="account_coordinator" required><br><br>
            </div>

        </div>


        <div class="form-col">
            <div class="form-row">
            <label for="account_email">Email:</label><br>
            <input type="email" id="account_email" name="account_email" required><br><br>

            </div>
            <div class="form-row">
            <label for="account_password">Password:</label><br>
            <input type="password" id="account_password" name="account_password" required><br><br>
            </div>
        </div>
        
        <div class="form-col">
            <label for="profile_image">Profile Image:</label><br>
            <input type="file" id="profile_image" name="profile_image" accept="image/*" required><br><br>

        </div>
        <div class="form-col">
             <label for="orgs_department">Select Type:</label><br>
            <select id="orgs_department" name="role" required>
                <option value="" disabled selected>Select an option</option>
                <option value="orgs">Organization</option>
                <option value="dept">Department</option>
            </select><br><br>
        </div>
           

            <div class="modalcreate-btn">
                <input type="submit" name="submit" value="Create Account">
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