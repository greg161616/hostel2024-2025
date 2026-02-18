<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


?>


<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible " content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
 <?php require('inc/link.php');?>
 <title> <?php echo $settings_r['site_title'] ?> HOME</title>

 <style>
        /* Enhanced styling for better aesthetics */
        :root {
            --primary-color: #c02510;
            --secondary-color: #333;
            --accent-color: #f8f9fa;
            --text-color: #2c3e50;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: var(--accent-color);
        }

        .availability-form {
            margin-top: -50px;
            z-index: 2;
            position: relative;
        }

        .card {
            transition: transform 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .custom-bg {
            background-color: var(--primary-color) !important;
        }

        .h-font {
            color: var(--secondary-color);
        }

        .btn-outline-danger {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline-danger:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* Enhanced modal styling */
        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(45deg, var(--primary-color), #e74c3c);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        /* Enhanced form styling */
        .form-control {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(192, 37, 16, 0.25);
        }

        /* Enhanced swiper styling */
        .swiper-slide {
            border-radius: 15px;
            overflow: hidden;
        }

        .swiper-pagination-bullet-active {
            background-color: var(--primary-color) !important;
        }

        /* Facilities section enhancement */
        .facility-item {
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .facility-item:hover {
            transform: translateY(-5px);
        }

        /* Testimonials enhancement */
        .testimonial-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow);
        }

        /* Responsive adjustments */
        @media screen and (max-width: 575px) {
            .availability-form {
                margin-top: 25px;
                padding: 0 35px;
            }
        }
    </style>

</head>
<body class="bg-light">

   <?php require('inc/header.php');?>

     <!-- Hostel image background -->

    <div class="container-fluid px-lg-4 mt-4">
    <div class="swiper swiper-container">
    <div class="swiper-wrapper">
        
      <!-- Swiper -->
        <?php 
         $res = selectAll('hostel');
         while ($row = mysqli_fetch_assoc($res))
         {
            $path = HOSTEL_IMG_PATH;
            echo <<< data
            <div class="swiper-slide">
                <img src="$path$row[image]" class="w-100 d-block" />
            </div>
            
            data;
         }
        ?>

            </div>
           
        </div>
    
    </div>





<!-- Availability form -->
<div class="container availability-form">
    <div class="row justify-content-center">
        <div class="col-lg-6 bg-white shadow p-4 rounded">
            <h5 class="mb-4 text-center">Check Booking Availability</h5>
            <form id="availabilityForm">
                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <label class="form-label" style="font-weight: 500;">Check-in</label>
                        <input type="date" class="form-control shadow-none" id="checkin_date" required>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label class="form-label" style="font-weight: 500;">Check-out</label>
                        <input type="date" class="form-control shadow-none" id="checkout_date" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-auto">
                        <button type="submit" class="btn text-white shadow-none custom-bg">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Modal to show available rooms -->
<div class="modal custom-modal" id="availabilityModal" tabindex="-1" aria-labelledby="availabilityModalLabel" aria-hidden="true">
    <div class="modal-dialog custom-modal-dialog">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title" id="availabilityModalLabel">Available Rooms</h5>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body custom-modal-body" id="availableRoomsList">
                <!-- Available rooms will be populated here -->
            </div>
        </div>
    </div>
</div>

<style>
    /* General styles for the modal */
.custom-modal {
    background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
}

.custom-modal-dialog {
    max-width: 600px; /* Set a maximum width */
    margin: auto;
    border-radius: 10px; /* Rounded corners */
}

/* Styling for modal content */
.custom-modal-content {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Modal header */
.custom-modal-header {
    background-color:rgb(192, 37, 16); /* Primary color */
    color: #fff;
    padding: 15px;
    border-bottom: 1px solid #ddd;
    border-radius: 10px 10px 0 0; /* Rounded top corners */
}

.custom-modal-title {
    font-size: 1.25rem;
    font-weight: bold;
}

/* Close button */
.custom-btn-close {
    background: none;
    border: none;
    color: #fff;
    opacity: 0.8;
}

.custom-btn-close:hover {
    opacity: 1;
}

/* Modal body */
.custom-modal-body {
    padding: 20px;
    font-size: 1rem;
    color: #333;
}

/* Add spacing to the modal list */
.custom-modal-body ul {
    list-style-type: none;
    padding: 0;
}

.custom-modal-body ul li {
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.custom-modal-body ul li:last-child {
    border-bottom: none;
}

</style>


<!-- Include jQuery from CDN (before your custom scripts) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Your custom script should go after jQuery -->
<script>
    // Your custom script here
    $('#availabilityForm').submit(function(event) {
    event.preventDefault();

    let checkinDate = $('#checkin_date').val();
    let checkoutDate = $('#checkout_date').val();
    // let timeIn = $('#time_in').val();
    // let timeOut = $('#time_out').val();

    // Ensure dates and times are correctly set
    if (checkinDate && checkoutDate ) {
        $.ajax({
            url: 'ajax/index_check_availability.php',
            method: 'POST',
            data: {
                checkin_date: checkinDate,
                checkout_date: checkoutDate
                // time_in: timeIn,
                // time_out: timeOut
            },
            success: function(response) {
                $('#availableRoomsList').html(response);
                $('#availabilityModal').modal('show');
            }
        });
    } else {
        alert("Please fill in all fields.");
    }
});
</script>






    <!-- Rooms -->
     <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">ROOMS</h2>
     <div class="container">
        <div class="row">

  <!-- script for showing a data in card about roomn  -->
  <?php 
        $res = selectAll('types_room');
        $path = TYPESROOM_IMG_PATH; // The path where the images are stored
        while($row = mysqli_fetch_assoc($res)) {
            echo <<<data
                <div class="col-lg-6 col-md-6 my-3">
                    <div class="card border-0 shadow" style="max-width: 550px; margin: auto;">
                        <img src="$path$row[image]" class="card-img-top" alt="$row[name]">
                        <div class="card-body">
                            <h5>$row[name]</h5>
                            <div class="mb-4">
                                <h6 class="mb-1">$row[description]</h6>
                            </div>
                            <div class="d-flex justify-content-evenly mb-2">
                                <a href="room.php?id=$row[id]" class="btn btn-sm btn-outline-danger shadow-none">See Rooms</a>
                            </div>
                        </div>
                    </div>
                </div>
            data;
        }
?>






        
     <!-- script for showing a data in card about roomn 
        <?php 
            $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=?  ORDER BY `id` DESC LIMIT 3", [1, 0], 'ii');

            while ($room_data = mysqli_fetch_assoc($room_res)) {
                // Get features of room 
                $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f 
                    INNER JOIN `room_features` rfea ON f.id = rfea.features_id 
                    WHERE rfea.room_id = '$room_data[id]'");

                $features_data = "";
                while ($fea_row = mysqli_fetch_assoc($fea_q)) {
                    $features_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>$fea_row[name]</span>";
                }

                // Get facilities of room 
                $fac_q = mysqli_query($con, "SELECT f.name FROM `facilities` f 
                    INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id 
                    WHERE rfac.room_id = '$room_data[id]'");

                $facilities_data = "";
                while ($fac_row = mysqli_fetch_assoc($fac_q)) {
                    $facilities_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>$fac_row[name]</span>";
                }

                // Get thumbnail of image
                $room_thumb = ROOMS_IMG_PATH . "thumbnail.jpg";
                $thumb_q = mysqli_query($con, "SELECT * FROM `room_image` WHERE `room_id`='$room_data[id]' AND `thumb`='1'");

                if (mysqli_num_rows($thumb_q) > 0) {
                    $thumb_res = mysqli_fetch_assoc($thumb_q);
                    $room_thumb = ROOMS_IMG_PATH . $thumb_res['image'];
                }

                // Check user type from session
                $price_display = '';
                if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external') {
                    // Show the price for external users only
                    $price_display = "<h6 class='mb-4'>₱$room_data[price] per Day/Night</h6>";
                }

                // Print room card

                 $book_btn = "";

                if (!$settings_r['shutdown']){

                    ///login before book
                    $login=0;
                    if (isset($_SESSION['login']) && $_SESSION['login']=true){
                        $login=1;
                    }
                    
                    ///show if not shutdown
                    $book_btn ="<button onclick='checkLoginToBook($login,$room_data[id])' class='btn btn-sm text-white custom-bg shadow-none'>Book Now</button>";
                }


                echo <<<data
                    <div class="col-lg-4 col-md-6 my-3">
                        <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
                            <img src="$room_thumb" class="card-img-top">
                            <div class="card-body">
                                <h5>$room_data[name]</h5>
                                $price_display
                                <div class="features mb-4">
                                    <h6 class="mb-1">Description</h6>
                                    $features_data
                                </div>
                                <div class="facilities mb-4">
                                    <h6 class="mb-1">Facilities</h6>
                                    $facilities_data
                                </div>
                                <div class="guest mb-4">
                                    <h6 class="mb-1">Guest</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">$room_data[adult] Adults</span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">$room_data[children] Children</span>
                                </div>
                                <div class="rating mb-4">
                                    <h6 class="mb-1">Ratings</h6>
                                    <span class="badge rounded-pill bg-light">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-evenly mb-2">
                                    $book_btn
                                    <a href="room_details.php?id=$room_data[id]" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                data;
            }
        ?> -->
         
            <div class="col-lg-12 text-center mt-5">
              <a href="room_details.php" class="btn btn-sm btn-outline-danger rounded-0 fw-bold shadow-none">More Rooms >>></a>
            </div>
        </div>
     </div>

     <!-- liabilities -->

     <?php 

        // Check if the user is logged in
        if (isset($_SESSION['uId'])) {
            // Fetch user ID from the session
            $user_id = $_SESSION['uId'];

            // Query liabilities for the logged-in user
            $sql = "SELECT * FROM liabilities WHERE user_id = $user_id";
            $result = $con->query($sql);

            if ($result && $result->num_rows > 0) {
                // Fetch liability details
                $liability = $result->fetch_assoc();
                $message = $liability['notes'];

                // Pass the message to JavaScript to show in the modal
                echo "<script>
                        window.onload = function() {
                            showLiabilityModal('$message');
                        };
                    </script>";
            }
        }
        ?>


<!-- Modal Structure -->
<div id="liabilityModal" class="liability-modal">
  <div class="liability-modal-content">
    <span class="close">&times;</span>
    <h4>Liability Notice</h4>
    <p id="liabilityMessage"></p>
  </div>
</div>


<!-- liabilities -->
<script>

function showLiabilityModal(message) {
  var modal = document.getElementById("liabilityModal");
  var messageElement = document.getElementById("liabilityMessage");
  messageElement.innerText = message;
  modal.style.display = "block";
  
  // Close modal when the user clicks the 'X'
  var span = document.getElementsByClassName("close")[0];
  span.onclick = function() {
    modal.style.display = "none";
  }

  // Close modal when the user clicks anywhere outside of the modal
  window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  }
}

</script>



     <style>
/* Base modal background */
.liability-modal {
  display: none; /* Hidden by default */
  position: fixed;
  z-index: 1100;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0, 0, 0, 0.5); /* Slightly darker overlay */
  padding-top: 60px;
}

/* Modal content styling */
.liability-modal-content {
  background-color: #fff;
  margin: 10% auto; /* Adjust this to move the modal closer to the center */
  padding: 25px;    /* Slightly larger padding for a more spacious look */
  border: 4px solid rgb(48, 38, 38); /* Thicker green border for elegance */
  border-radius: 8px; /* Rounded corners for a softer look */
  width: 40%;       /* Decrease the width for a compact modal */
  box-shadow: 0 4px 12px rgba(251, 249, 249, 0.2); /* Subtle shadow for depth */
  transition: transform 0.3s ease-in-out; /* Smooth transition */
}

/* Modal header to contain the close button */
.modal-header {
  display: flex;
  justify-content: flex-end;
}

/* Close button styling (larger 'X') */
.liability-modal .close {
  color: #aaa;
  font-size: 36px;  /* Larger close button */
  font-weight: bold;
  cursor: pointer;
}

.liability-modal .close:hover,
.liability-modal .close:focus {
  color: #333;
  text-decoration: none;
}

/* Modal content title styling */
.liability-modal h4 {
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 15px;
  color: #333;
  text-align: center;
}

/* Liability message styling */
.liability-modal p {
  font-size: 16px;
  line-height: 1.6;
  color: #555;
  text-align: center;
}

  .liability-modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1000; /* Sit on top */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgba(0, 0, 0, 0.5); /* Black background with opacity */
  }

  .liability-modal-content {
    background-color: #fefefe;
    margin: 10% auto; /* Center vertically and horizontally */
    padding: 20px;
    border-radius: 8px;
    width: 40%; /* Adjust the width as needed */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    text-align: center;
  }

  .liability-modal-content h4 {
    font-size: 1.5em;
    margin-bottom: 10px;
    color: #333;
  }

  .liability-modal-content p {
    font-size: 1em;
    color: #555;
  }

  .close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
  }

  .close:hover,
  .close:focus {
    color: #000;
    text-decoration: none;
  }


     </style>



          <!-- Facilities -->
          <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">FACILITIES</h2>
     <div class="container">
            <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">

            <?php 
              $res = mysqli_query($con,"SELECT * FROM `facilities` ORDER BY `id` DESC  LIMIT 5");
              $path = FACILITIES_IMG_PATH;

              while($row = mysqli_fetch_assoc($res)) {
                echo <<<data
                    <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                        <img src="$path$row[icon]" width="60px">
                        <h5 class="mt-3">$row[name]</h5>
                    </div>

               data;
              }
            ?>

                <div class="col-lg-12 text-center mt-5">
                    <a href="facilities.php" class="btn btn-sm btn-outline-danger rounded-0 fw-bold shadow-none">More Facilities >>></a>
                </div>            
            </div>
     </div>

<?php 

$img_path = USERS_IMG_PATH;
?>

<!-- Testimonials -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">TESTIMONIALS</h2>
<div class="container mt-5">
    <!-- Swiper -->
    <div class="swiper swipertest">
        <div class="swiper-wrapper mb-5" id="review-container"></div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="col-lg-12 text-center mt-5">
        <a href="about.php" class="btn btn-sm btn-outline-danger rounded-0 fw-bold shadow-none">Know More >>></a>
    </div>
</div>

<!-- testimonials script -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const imgPath = "<?php echo USERS_IMG_PATH; ?>"; // Pass PHP variable to JS

    fetch('fetch_reviews.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error(data.error);
                return;
            }

            const reviewContainer = document.getElementById('review-container');
            reviewContainer.innerHTML = data.map(review => `
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center mb-3">
                        <img src="${imgPath}${review.profile}" loading="lazy" width="30px"> <!-- Use imgPath here -->
                        <h6 class="m-0 ms-2">${review.name}</h6>
                    </div>
                    <p>${review.review}</p>
                    <div class="rating">
                        ${[...Array(5)].map((_, i) => `
                            <i class="bi ${i < review.rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary'}"></i>
                        `).join('')}
                    </div>
                </div>
            `).join('');
        })
        .catch(error => {
            console.error('Error fetching reviews:', error);
        });
});
</script>


    <!-- Reach Us --->



    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">REACH US</h2>
    <div class="container">
       <div class="row">
        <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
            <iframe class="w-100 rounded" height="320px" src="<?php echo $contact_r['iframe'] ?>" loading= "lazy"></iframe>
        </div>
        <div class="col-lg-4 col-md-4 ">
           <div class="bg-white p-4 rounded mb-4">
            <h5>Call Us</h5>
            <a href="tel: +<?php echo $contact_r['pn1'] ?>" class="d-inline-block mb-2 text-decoration-none text-dark">
                <i class="bi bi-telephone-fill"></i> +<?php echo $contact_r['pn1'] ?>
            </a>
            <br>
            <?php 
              if ($contact_r['pn2']!=''){
                echo <<< data
                    <a href="tel: +$contact_r[pn2]" class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +$contact_r[pn2]
                    </a>
                data;
              }
            ?>
         
           </div>
           <div class="bg-white p-4 rounded mb-4">
            <h5>Follow  Us</h5>
   
            <a href="<?php echo $contact_r['fb'] ?>" class="d-inline-block mb-3">
                <span class="badge bg-light text-dark fs-6 p-2">
                 <i class="bi bi-facebook m-1"></i> Facebook
                </span>
             </a>
         
           </div>
        </div>
       </div>
    </div>


    <!-- password reset modal  -->

    <div class="modal fade" id="recoveryModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <form id="recovery-form" >
                <div class="modal-header ">
                <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-shield-lock fs-3 me-2"></i> Set a new Password
                    </h5>
                </div>
                <div class="modal-body">
                
                  <div class="mb-4">
                    <label class="form-label">New Password</label>
                    <input type="password" name="pass" required class="form-control shadow-none">
                    <input type="hidden" name="email" >
                    <input type="hidden" name="token" >
                </div>
                <div class="mb-2 text-end">
                 <button type="button"  class="btn  shadow-none me-2"  data-bs-dismiss="modal">CANCEL </button> 
                 <button type="submit" class="btn btn-danger shadow-none">SUBMIT</button>
                </div>
                </div>
            </form>
            
            </div>
        </div>
  </div>



    <?php require('inc/footer.php');?>

<!-- modal for recovery  -->
    <?php 

    if (isset($_GET['account_recovery']))
    {
        $data = filteration($_GET);

        $t_date = date("Y-m-d");

        $query = select("SELECT * FROM `user_reg` WHERE `email`=? AND `token`=? AND `t_expired`=? LIMIT 1",
        [$data['email'],$data['token'],$t_date],'sss');

        if(mysqli_num_rows($query)==1)
        {
            echo <<<showModal
                <script>
                var myModal = document.getElementById('recoveryModal');

                 myModal.querySelector("input[name='email']").value = '$data[email]';
                 myModal.querySelector("input[name='token']").value = '$data[token]';

                var modal = bootstrap.Modal.getOrCreateInstance(myModal);
                modal.show();
               </script>
            showModal;
  
        }
        else{
           alert ("error", "Invalid or expired Link!");
        }

    }
    
    ?>


     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
     <script>


            var swiper = new Swiper(".swiper-container", {
                spaceBetween: 30,
                effect: "fade",
                loop: true,
                autoplay:{
                    delay:3500,
                    disableOnInteraction: false,
                }
            });

            var swiper = new Swiper(".swipertest", {
                    effect: "coverflow",
                    grabCursor: true,
                    centeredSlides: true,
                    slidesPerView: "auto",
                    slidesPerView: "3",
                    loop: true,
                    coverflowEffect: {
                        rotate: 50,
                        stretch: 0,
                        depth: 100,
                        modifier: 1,
                        slideShadows:false,
                    },
                    pagination: {
                        el: ".swiper-pagination",
                    },
                    breakpoints: {
                    320:{
                        slidesPerView: 1,
                    },
                    640:{
                        slidesPerView: 1,
                    },
                    7680:{
                        slidesPerView: 2,
                    },
                    1024:{
                        slidesPerView: 3,
                    },
                    }
                });
     
     ///recover account

     let recovery_form = document.getElementById('recovery-form');

     recovery_form.addEventListener('submit', (e)=> {
            e.preventDefault();

            let data = new FormData();

            data.append('email', recovery_form.elements['email'].value);
            data.append('token', recovery_form.elements['token'].value);
            data.append('pass', recovery_form.elements['pass'].value);
            data.append('recover_user', '');

            var myModal = document.getElementById('recoveryModal');
            var modal = bootstrap.Modal.getInstance(myModal);
            modal.hide();

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/login_register.php", true);

            xhr.onload = function() {
            
                if (this.responseText == 'failed') {
                    alert('error',"Account reset  failed.");
                } 

                else {
                    alert('success',"Account reset Successful");
                    recovery_form.reset();
                
                }
            }

            xhr.send(data);
        });

     </script>

    </body>
</html>