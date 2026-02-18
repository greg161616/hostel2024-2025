<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible " content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/link.php'); ?>
  <title> <?php echo $settings_r['site_title'] ?> Banquet</title>


</head>

<!-- Custom CSS for a Professional Look -->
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


<body class="bg-light">

  <?php require('inc/header.php'); ?>

  <div class="container mb-5">
     <h2 class="fw-bold h-font text-center">Profile</h2>
  
    <?php
        // Fetch user data based on user id or unique_id
        $sql = "SELECT * FROM user_reg WHERE id = $user_id"; // Adjust based on your needs
        $result = $con->query($sql);

        // Check if user data is found
        if ($result->num_rows > 0) {
            // Fetch user data
            $user = $result->fetch_assoc();
        } else {
            echo "No user found.";
            exit();
        }
      ?>

          
          <div class="container py-5">
            <div class="row justify-content-center">
              <div class="col-lg-8 col-md-10">
                <!-- Profile Card -->
                <div class="card shadow-lg border-light rounded">
                  <div class="card-body text-center">
                    <!-- Profile Image -->
                    <div class="mb-4">
                      <!-- Use the constant for the image path -->
                      <img src="<?php echo !empty($user['profile']) ? USERS_IMG_PATH . $user['profile'] : USERS_IMG_PATH . 'default-profile.jpg'; ?>" 
                          alt="Profile Picture" class="rounded-circle" width="150">
                    </div>

                    <!-- Profile Information -->
                    <h3 class="fw-bold mb-3"><?php echo $user['name']; ?></h3>
                    <p class="text-muted"><?php echo $user['email']; ?></p>

                    <!-- Detailed Information -->
                    <div class="row mt-4">
                      <!-- Phone Number -->
                      <div class="col-12 col-md-6 mb-3">
                        <h6 class="text-muted">Phone Number</h6>
                        <p><?php echo $user['phonenum']; ?></p>
                      </div>
                      <!-- Address -->
                      <div class="col-12 col-md-6 mb-3">
                        <h6 class="text-muted">Address</h6>
                        <p><?php echo $user['address']; ?></p>
                      </div>

                      <!-- Pin Code -->
                      <div class="col-12 col-md-6 mb-3">
                        <h6 class="text-muted">Pin Code</h6>
                        <p><?php echo $user['pincode']; ?></p>
                      </div>

                      <!-- Date of Birth -->
                      <div class="col-12 col-md-6 mb-3">
                        <h6 class="text-muted">Date of Birth</h6>
                        <p><?php echo $user['dob']; ?></p>
                      </div>
                    </div>

                    <!-- Edit Profile Button -->
                    <div class="mt-4">
                      <!-- Button to trigger modal -->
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



<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editProfileLabel">Edit Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editProfileForm" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="container-fluid mb-2">
            <div class="row">
              <div class="col-md-6 ps-0 mb-3">
                <label class="form-label">Name</label>
                <input name="name" type="text" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 ps-0 mb-3">
                <label class="form-label">Phone Number</label>
                <input name="phonenum" type="number" class="form-control shadow-none" required>
              </div>
              <!-- Profile Image Preview -->
              <div class="col-md-6 p-0 mb-3">
                <label class="form-label">Picture</label>
                <input name="profile" type="file" accept=".jpeg, .png, .jpg, .webp" class="form-control shadow-none">
                <img id="profilePreview" src="" alt="Profile Picture" class="img-thumbnail mb-3" style="max-width: 100px; display: none;">
              </div>
              <div class="col-md-12 p-0 mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control shadow-none" rows="1" required></textarea>
              </div>
              <div class="col-md-6 ps-0 mb-3">
                <label class="form-label">Pin Code</label>
                <input name="pincode" type="number" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 p-0 mb-3">
                <label class="form-label">Date of Birth</label>
                <input name="dob" type="date" class="form-control shadow-none" required>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>




<script>
document.getElementById('editProfileForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  // Validate if at least one field is changed or if profile image is provided
  const formData = new FormData(this);
  const profileInput = document.querySelector('input[name="profile"]');
  const profilePreview = document.getElementById('profilePreview');
  
  // Check if the user has selected a profile image or any other field is changed
  if (!profileInput.files.length && !formData.get('name') && !formData.get('phonenum') && !formData.get('address') && !formData.get('pincode') && !formData.get('dob')) {
    alert('No changes detected. Please update your profile information.');
    return;
  }

  try {
    const response = await fetch('ajax/update-profile.php', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();
    if (result.success) {
      alert('success','Profile updated successfully!');
      location.reload();
    } else {
      alert('warning','Failed to update profile: ' + result.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert('warning','An error occurred while updating the profile.');
  }
});


// Handle file input preview
document.querySelector('input[name="profile"]').addEventListener('change', function (e) {
  const file = e.target.files[0];
  const preview = document.getElementById('profilePreview');
  if (file) {
    const reader = new FileReader();
    reader.onload = function () {
      preview.src = reader.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }
});

document.getElementById('editProfileModal').addEventListener('show.bs.modal', async function () {
  try {
    const response = await fetch('ajax/get-user-data.php');
    const userData = await response.json();

    if (userData.success) {
      const form = document.getElementById('editProfileForm');
      form.name.value = userData.data.name;
      form.phonenum.value = userData.data.phonenum;
      form.address.value = userData.data.address;
      form.pincode.value = userData.data.pincode;
      form.dob.value = userData.data.dob;

      if (userData.data.profile) {
        document.getElementById('profilePreview').src = userData.data.profile;
        document.getElementById('profilePreview').style.display = 'block';
      } else {
        document.getElementById('profilePreview').style.display = 'none';
      }
    } else {
      alert('warning','Failed to load user data: ' + userData.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert('warning','An error occurred while fetching user data.');
  }
});


  
</script>





  <?php require('inc/footer.php'); ?>





</body>
</html>
