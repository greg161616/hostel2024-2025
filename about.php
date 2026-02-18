<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible " content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
 <?php require('inc/link.php');?>
 <title> <?php echo $settings_r['site_title'] ?> ABOUT</title>
 
 <style>
    .box{
        border-top-color: var(--teal) !important;
    }
 </style>

</head>
<body class="bg-light">

   <?php require('inc/header.php');?>

   <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">ABOUT US</h2>
    <p class="text-center mt-3">
        The campus is located in Nasugbu, Batangas, near key landmarks like the Globe 
        Telecom Building and Kainan sa Dalampasigan Restaurant. To the north and east, 
        it is bordered by the Nasugbu Poblacion proper, while Brgy. Bucana lies to the south 
        and Nasugbu Bay to the west.
        It’s easily accessible via public transport from PITX, Coastal Road, or Pasay terminals 
        in Manila. By car, you can take the scenic route through SLEX and Tagaytay or drive via 
        Cavitex and the tunnel through Mount Palay Palay, leading directly to Nasugbu.
        The campus covers 4.159 hectares, split into two areas. Area I is near the shoreline and
        features most of the campus buildings, including the historic administration building. 
        The second area, known as the PESS Ground or Roxas-Gargollo Sports Field, spans 1.6849 hectares
        and is used for sports, PE classes, and outdoor activities. The BatStateU Hostel and Higher Education 
        Building, where most classes are held, are also in this section.
    </p>
</div>


  <!--image -->

   <div class="container">
    <div class="row justify-content-between align-items-center">
        <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
          <div><h3 class="mb-3">VISION</h3>
            A leading University in the region which shapes a globally competent
             citizen imbued with moral courage nurtured through values and quality education.
            </div>
            
             <br>
             <div>
             <h3 class="mb-3">MISSION</h3>
            Batangas State University commits to develop productive citizens by providing the highest standard of instruction, research, extension service and production through
             value-laden learning ex-periences, community partnerships and internationalization initia-tives.
             </div>
             <br>

             <h3 class="mb-3">UNIVERSITY CORE VALUES</h3>
<ul>
    <li>Spirituality</li>
    <li>Nationalism</li>
    <li>Harmony & Teamwork</li>
    <li>Commitment to Excellence and Service</li>
    <li>Transparency, Honesty, and Accountability</li>
    <li>Concern for the Environment</li>
    <li>Human Dignity and Gender Equality</li>
</ul>

        </div>
        <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1">
            <img src="images/about/hostel.JPG" class="w-50 h-70">

        </div>
    </div>
   </div>

   <!-- cardimage -->

   <div class="container mt-5">
    <div class="row">

            <?php
                $sql = "SELECT COUNT(id) AS total_rooms FROM rooms WHERE removed = 0 AND status = 1";
                $result = $con->query($sql);

                $total_rooms = 0;
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $total_rooms = $row['total_rooms'];
                }
            ?>

            <div class="col-lg-4 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/hostel.png" width="70px">
                    <h4 class="mt-3"><?php echo $total_rooms; ?> ROOMS</h4>
                </div>
            </div>


                  <?php

                $sql = "SELECT COUNT(id) AS total_users FROM user_reg WHERE status = 1";
                $result = $con->query($sql);

                $total_users = 0;
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $total_users = $row['total_users'];
                }
                ?>

                <div class="col-lg-4 col-md-6 mb-4 px-4">
                    <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                        <img src="images/about/customer.png" width="70px">
                        <h4 class="mt-3"><?php echo $total_users; ?> Customers</h4>
                    </div>
                </div>




                <?php

                $sql_room_reviews = "SELECT COUNT(id) AS total_room_reviews FROM room_reviews";
                $sql_function_room_reviews = "SELECT COUNT(id) AS total_function_room_reviews FROM function_room_reviews";

                $result_room_reviews = $con->query($sql_room_reviews);
                $result_function_room_reviews = $con->query($sql_function_room_reviews);

                $total_room_reviews = 0;
                $total_function_room_reviews = 0;

                if ($result_room_reviews && $result_room_reviews->num_rows > 0) {
                    $row = $result_room_reviews->fetch_assoc();
                    $total_room_reviews = $row['total_room_reviews'];
                }

                if ($result_function_room_reviews && $result_function_room_reviews->num_rows > 0) {
                    $row = $result_function_room_reviews->fetch_assoc();
                    $total_function_room_reviews = $row['total_function_room_reviews'];
                }

                // Combine the total reviews from both tables
                $total_reviews = $total_room_reviews + $total_function_room_reviews;
                ?>

                <div class="col-lg-4 col-md-6 mb-4 px-4">
                    <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                        <img src="images/about/ratings.png" width="70px">
                        <h4 class="mt-3"><?php echo $total_reviews; ?> REVIEWS</h4>
                    </div>
                </div>

        
    </div>
   </div>

   <h3 class="my-3 h-font text-center">MANAGEMENT TEAM</h3>

   <div class="container px-4">
     <!-- Swiper -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper mb-5">
      
    <?php 
     $about_r = selectAll('team_details');
     $path = ABOUT_IMG_PATH;

     while($row = mysqli_fetch_assoc($about_r)){
      echo <<< data
        <div class="swiper-slide bg-whte text-center overflow-hidden rounded ">
          <img src="$path$row[picture]" class="w-25 h-50">
          <h5 class="mt-2">$row[name]</h5>
        </div>

      data;
     }
    ?>
    </div>
    <div class="swiper-pagination"></div>
  </div>

   </div>




    <?php require('inc/footer.php');?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <!-- script for Swiper about -->
            <script>
                var swiper = new Swiper(".mySwiper", {
                
                spaceBetween:40,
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
                    slidesPerView: 3,
                  },
                  1024:{
                    slidesPerView: 3,
                  },
                }
                });
            </script>
  
    </body>
</html>