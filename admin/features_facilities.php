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
    <title>Admin Panel Features and Facilities</title>
    <?php require ('inc/link.php'); ?>
</head>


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
          <h3 class="mb-4" >FEATURES AND FACILITIES</h3>


            <div class="card border-0 shadow mb-4" >
              <div class="card-body">

                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title m-0" >FEATURES</h5>
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#feature-s">
                    <i class="bi bi-plus-square-fill"></i> Add
                    </button>
                </div>

                <!-- table for features -->
                  
                <div class="table-responsive-md" style="height: 250px; overflow-y: scroll;">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr style="background-color: #b22234; color: #FFFFFF;">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="feature-data" >      
                                </tbody>
                            </table>
                </div>

              </div>
            </div>

<!-- table for facilities -->
            <div class="card border-0 shadow mb-4" >
              <div class="card-body">

                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title m-0" >FACILITIES</h5>
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#facility-s">
                    <i class="bi bi-plus-square-fill"></i> Add
                    </button>
                </div>
                  
                <div class="table-responsive-md" style="height: 250px; overflow-y: scroll;">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr style="background-color: #b22234; color: #FFFFFF;">
                                        <th scope="col">#</th>
                                        <th scope="col">Icon</th>
                                        <th scope="col">Name</th>
                                        <th scope="col" width="40%">Description</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="facilities-data" >      
                                </tbody>
                            </table>
                </div>

              </div>
            </div>


          </div>
        </div>
    </div>


    <!-- Features MOdal -->

    <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
              <form id ="feature_s_form" >
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Add Features</h5>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                          <label class="form-label fe-bold">Name</label>
                          <input type="text" name="feature_name"  class="form-control shadow-none" required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                      <button type="submit"  class="btn custom-bg text-white shadow-none">SUBMIT</button>
                    </div>
                  </div> 
              </form>
            </div>
          </div>


          <!-- facilities modal -->

       <div class="modal fade" id="facility-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
              <form id ="facility_s_form" >
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Add Facility</h5>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                          <label class="form-label fe-bold">Name</label>
                          <input type="text" name="facility_name"  class="form-control shadow-none" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label fw-bold">Icon</label>
                          <input type="file" name="facility_icon" accept=".svg" class="form-control shadow-none" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Description</label>
                          <textarea name="facility_desc" class="form-control sahdow-none"  rows="3"></textarea>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                      <button type="submit"  class="btn custom-bg text-white shadow-none">SUBMIT</button>
                    </div>
                  </div> 
              </form>
              
            </div>
      </div>
  

    <?php require ('inc/script.php'); ?>
     <script src="script/feature_facilities.js"></script>

  

</body>
</html>