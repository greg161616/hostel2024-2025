<?php 
   require ('inc/essentials.php');
   require ('inc/db_config.php');
   adminLogin();




   if (isset($_GET['del'])) {
    // Sanitize the GET data
    $frm_data = filteration($_GET);

    // Check if "del=all" is passed in the URL
    if ($frm_data['del'] == 'all') {
        $q = "DELETE FROM `liabilities`";
        if (mysqli_query($con, $q)) {
            $_SESSION['alert'] = ['type' => 'success', 'message' => 'All liabilities deleted'];
        } else {
            $_SESSION['alert'] = ['type' => 'error', 'message' => 'Operation failed: ' . mysqli_error($con)];
        }
    } else {
        // If a specific record is to be deleted
        $q = "DELETE FROM `liabilities` WHERE `id` = ?";
        $values = [$frm_data['del']];
        
        // Use your custom delete function (p_delete)
        if (p_delete($q, $values, 'i')) {
            $_SESSION['alert'] = ['type' => 'success', 'message' => 'Liability record deleted'];
        } else {
            $_SESSION['alert'] = ['type' => 'error', 'message' => 'Operation failed'];
        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Liabilities</title>
    <?php require ('inc/link.php'); ?>
</head>


<style>
 /* General Modal Styles */
 .modal {
    display: none;
    position: fixed;
    z-index: 1000;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    overflow: auto;
    padding: 0 15px;
  }

  .modal-dialog {
    position: relative;
    margin: 5% auto;
    background: #fff;
    border-radius: 8px;
    max-width: 500px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    animation: fadeIn 0.3s ease-out;
  }

  .modal-content {
    padding: 20px;
  }

  .modal h2 {
    margin-top: 0;
    font-size: 1.5rem;
    color: #333;
    text-align: center;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    font-size: 0.9rem;
    color: #555;
  }

  .form-group input,
  .form-group textarea {
    width: 100%;
    padding: 10px;
    font-size: 0.9rem;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  .form-group textarea {
    resize: vertical;
    min-height: 80px;
  }

  .close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 1.5rem;
    color: #555;
    cursor: pointer;
  }

  .close-btn:hover {
    color: #000;
  }

  /* Responsive Styles */
  @media (max-width: 768px) {
    .modal-dialog {
      width: 100%;
      margin: 10% auto;
    }

    .modal-content {
      padding: 15px;
    }
  }

  /* Animation */
  @keyframes fadeIn {
    from {
      opacity: 0;
    }
    to {
      opacity: 1;
    }
  }

  /* Ensure modal appears above other elements */
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1050; /* Higher than any other element */
  }

  .modal-dialog {
    position: relative;
    margin: auto;
    top: 20%;
    width: 40%;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    z-index: 1100; /* Ensures it is above the modal backdrop */
  }

  .close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 20px;
    cursor: pointer;
    z-index: 1101; /* Above everything within the modal */
  }

  /* Table styles (optional adjustments to prevent issues) */
  .table-responsive-md {
    position: relative;
    z-index: 1; /* Ensure it's below the modal */
  }


</style>


<body class="bg-ligth">
    
<?php require('inc/header.php');
?>

  <div class="container-fluid" id="main-content">
    <div class="row">
    <style>
    .content-wrapper {
    margin-top: calc(50px + 1rem); /* 50px = taas ng header, adjust as needed */
}
</style>
    <div class="col-lg-10 ms-auto p-5 overflow-hidden content-wrapper">
          <h3 class="mb-4" >LIST OF USER LIABILITIES</h3>
            <div class="card border-0 shadow mb-4" >
              <div class="card-body">


              <button type="button" class="btn btn-outline-dark modal-btn mb-5 " id="open-modal-btn" >Set Liabilities</button>

                  <div class="table-responsive-md" style="height: 350px; overflow-y: scroll;">
                    <table class="table table-hover table-bordered">
                      <thead class="sticky-top">
                        <tr style="background-color: #b22234; color: #FFFFFF;">
                          <th scope="col">#</th>
                          <th scope="col">Reservation No.</th>
                          <th scope="col">Name</th>
                          <th scope="col">Amount</th>
                          <th scope="col">Notes</th>
                          <th scope="col">Date Created</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $q = "SELECT * FROM `liabilities` ORDER BY `date_created` DESC";
                        $data = mysqli_query($con, $q);
                        $i = 1;

                        while ($row = mysqli_fetch_assoc($data)) {
                          $actionButtons = "<a href ='?del=$row[id]' class='btn btn-sm rounded-pill btn-danger mt-2'>Delete</a>";

                          echo <<<message
                          <tr>
                            <td>$i</td>
                            <td>$row[reservation_no]</td>
                            <td>$row[name]</td>
                            <td>$row[amount]</td>
                            <td>$row[notes]</td>
                            <td>$row[date_created]</td>
                            <td>$actionButtons</td>
                          </tr>
                          message;
                          $i++;
                        }
                        ?>
                      </tbody>
                    </table>
                </div>
              </div>


          </div>
        </div>
    </div>
  

<!-- Modal Structure -->
<div id="liability-modal" class="modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <span id="close-modal" class="close-btn">&times;</span>
      <h2>Set Liabilities for User</h2>
      <form id="liability-form">
        <div class="form-group">
          <label for="reservation_no">Reservation No.</label>
          <input type="text" id="reservation_no" name="reservation_no" placeholder="Reservation No" required>
        </div>

        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" placeholder="Name" required readonly>
        </div>

        <div class="form-group">
          <label for="amount">Liability Amount:</label>
          <input type="number" id="amount" name="amount" placeholder="Enter liability amount" required>
        </div>

        <div class="form-group">
          <label for="notes">Notes:</label>
          <textarea id="notes" name="notes" placeholder="Enter any notes here"></textarea>
        </div>
        <input type="hidden" id="user_id" name="user_id">
        <button type="submit" class="btn btn-dark">Save Liability</button>
      </form>
    </div>
  </div>
</div>



<script>
const modal = document.getElementById('liability-modal');
  const openModalBtn = document.getElementById('open-modal-btn');
  const closeModal = document.getElementById('close-modal');

  // Open Modal
  openModalBtn.addEventListener('click', () => {
    modal.style.display = 'block';
  });

  // Close Modal
  closeModal.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  // Close Modal on Outside Click
  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.style.display = 'none';
    }
  });

  // Existing JavaScript Code
  document.getElementById('reservation_no').addEventListener('input', function() {
  var bookingNo = this.value;

  if (bookingNo) {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax/check_booking.php?reservation_no=' + bookingNo, true);
    xhr.onload = function() {
      if (xhr.status == 200) {
        var response = JSON.parse(xhr.responseText);
        if (response.success) {
          document.getElementById('name').value = response.full_name;
          document.getElementById('user_id').value = response.user_id;  // Set user_id here
        } else {
          alert('warning', 'No user found for this reservation number.');
        }
      } else {
        alert('warning', 'Error fetching user data.');
      }
    };
    xhr.send();
  } else {
    document.getElementById('name').value = '';
    document.getElementById('user_id').value = '';  // Reset user_id when no booking number is entered
  }
});



  document.getElementById('liability-form').addEventListener('submit', function(e) {
  e.preventDefault();
  var formData = new FormData(this);

  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'ajax/check_booking.php', true);
  xhr.onload = function() {
    if (xhr.status == 200) {
      var response = JSON.parse(xhr.responseText);
      if (response.success) {
        alert('success', 'Liability saved successfully');
        
        // Append the new liability to the table
        var tableBody = document.querySelector('table tbody');
        var newRow = document.createElement('tr');
        newRow.innerHTML = `
          <td>${tableBody.children.length + 1}</td>
          <td>${formData.get('reservation_no')}</td>
          <td>${formData.get('name')}</td>
          <td>${formData.get('amount')}</td>
          <td>${formData.get('notes')}</td>
          <td>${new Date().toLocaleDateString()}</td>
          <td><a href='?del=' class='btn btn-sm rounded-pill btn-danger mt-2'>Delete</a></td>
        `;
        tableBody.prepend(newRow);

        // Reset the form and close the modal
        document.getElementById('liability-form').reset();
        modal.style.display = 'none';
      } else {
        alert('warning', response.message || 'Error saving liability');
      }
    } else {
      alert('warning', 'Error saving liability');
    }
  };
  xhr.send(formData);
});

</script>




    <?php require ('inc/script.php'); ?>





</body>
</html>