<?php 
   require ('inc/essentials.php');
   require ('inc/db_config.php');
   adminLogin();
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel User Message</title>
    <?php require ('inc/link.php'); ?>
</head>

<style>
  .card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }
  .card-body {
    padding: 3rem;
  }
  .rounded-circle {
    border: 4px solid #f8f9fa;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }
  .fw-bold {
    font-weight: 700;
  }
  .text-muted {
    color: #6c757d;
  }
  .btn-primary {
    background-color: #007bff;
    border-color: #007bff;
  }
  .btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
  }
  .container {
    max-width: 1140px;
  }
</style>
<body class="bg-ligth">
    
<?php require('inc/header.php');
?>

  <div class="container-fluid" id="main-content">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">

             <?php


                $admin_id = $_SESSION['adminId']; // Correct session variable

                // Fetch admin data
                $sql = "SELECT * FROM admin_cred WHERE sr_no = ?";
                $stmt = $con->prepare($sql);

                if (!$stmt) {
                    die("Error preparing statement: " . $con->error);
                }

                $stmt->bind_param("i", $admin_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $admin = $result->fetch_assoc();
                } else {
                    echo "No admin profile found.";
                    exit();
                }

                $stmt->close();
                $con->close();
                ?>

          <div class="container mb-5">
              <h2 class="fw-bold h-font text-center">Admin Profile</h2>

              <div class="container py-5">
                  <div class="row justify-content-center">
                      <div class="col-lg-8 col-md-10">
                          <!-- Profile Card -->
                          <div class="card shadow-lg border-light rounded">
                              <div class="card-body text-center">
                                  <!-- Profile Image -->
                                  <div class="mb-4">
                                  <img id="profileImage" src="<?php echo !empty($admin['profile']) ? USERS_IMG_PATH . htmlspecialchars($admin['profile']) : USERS_IMG_PATH . 'default-profile.jpg'; ?>" 
                                      alt="Admin Profile Picture" class="rounded-circle" width="150">

                                    </div>


                                  <!-- Profile Information -->
                                    <!-- Profile Information -->
                                    <h3 id="adminNameDisplay" class="fw-bold mb-3"><?php echo htmlspecialchars($admin['admin_name']); ?></h3>
                                    <p id="userEmailDisplay" class="text-muted"><?php echo htmlspecialchars($admin['user_email']); ?></p>


                                  <!-- Detailed Information -->
                                  <div class="row mt-4">
                                      <!-- Username -->
                                      <div class="col-12 col-md-6 mb-3">
                                          <h6 class="text-muted">Username</h6>
                                          <p><?php echo htmlspecialchars($admin['admin_name']); ?></p>
                                      </div>
                                      <!-- Email -->
                                      <div class="col-12 col-md-6 mb-3">
                                          <h6 class="text-muted">Email</h6>
                                          <p><?php echo htmlspecialchars($admin['user_email']); ?></p>
                                      </div>
                                  </div>

                                  <!-- Edit Profile Button -->
                                  <div class="mt-4">
                                      <button type="button" class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                          Edit Profile
                                      </button>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

       </div>
    </div>



<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="profile.php" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="adminName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="adminName" name="admin_name" value="<?php echo htmlspecialchars($admin['admin_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="userEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="userEmail" name="user_email" value="<?php echo htmlspecialchars($admin['user_email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="adminPass" class="form-label">Password</label>
                        <input type="password" class="form-control" id="adminPass" name="admin_pass" placeholder="Enter new password or leave blank">
                    </div>
                    <div class="mb-3">
                        <label for="profilePicture" class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" id="profilePicture" name="profile">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
  document.querySelector("form").addEventListener("submit", function (e) {
    e.preventDefault(); // Prevent the default form submission

    let formData = new FormData(this);

    // Only send password if it's not empty
    let password = formData.get("admin_pass");
    if (!password) {
        formData.delete("admin_pass"); // Prevent empty password from being sent
    }

    fetch("ajax/update_profile.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('success', "Profile updated successfully!");

            // Update UI dynamically
            const adminNameDisplay = document.querySelector("#adminNameDisplay");
            const userEmailDisplay = document.querySelector("#userEmailDisplay");
            const profileImage = document.querySelector("#profileImage");

            if (adminNameDisplay) adminNameDisplay.textContent = formData.get("admin_name");
            if (userEmailDisplay) userEmailDisplay.textContent = formData.get("user_email");
            if (profileImage && data.profile) profileImage.src = data.profile;

            // Close the modal after a successful update
            const modal = new bootstrap.Modal(document.getElementById('editProfileModal'));
            modal.hide();
        } else {
            alert('warning', "Error updating profile: " + data.error);
        }
    })
    .catch(err => console.error("Error:", err));
});



</script>




    <?php require ('inc/script.php'); ?>



</body>
</html>