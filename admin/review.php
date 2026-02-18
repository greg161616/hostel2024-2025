<?php 
   require ('inc/essentials.php');
   require ('inc/db_config.php');
   adminLogin();


   function deleteReview($con, $id, $type) {
    // Tukuyin kung aling table ang gagamitin batay sa type
    $table = ($type === 'Function Room') ? 'function_room_reviews' : 'room_reviews';

    // SQL query para sa pag-delete
    $q = "DELETE FROM `$table` WHERE `id` = ?";
    $stmt = $con->prepare($q);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        return true; // Tagumpay ang pag-delete
    } else {
        return false; // May error sa pag-delete
    }
}
  
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel User Message</title>
    <?php require ('inc/link.php'); ?>
</head>


<body class="bg-ligth">
    
<?php require('inc/header.php');
?>

  <div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
          <h3 class="mb-4" >Rate And Review </h3>


            <div class="card border-0 shadow mb-4" >
              <div class="card-body">
                
              <div class="table-responsive-md" style="height: 350px; overflow-y: scroll;">
    <table class="table table-hover table-bordered">
        <thead class="sticky-top">
            <tr class="bg-dark text-light">
                <th scope="col">#</th>
                <th scope="col">Reservation ID</th>
                <th scope="col">User ID</th>
                <th scope="col" width="10%">Rating</th>
                <th scope="col" width="35%">Review</th>
                <th scope="col">Created At</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch data from both tables
            $q = "
                SELECT id, reservation_id, user_id, rating, review, created_at, 'Function Room' AS type 
                FROM function_room_reviews 
                UNION ALL 
                SELECT id, reservation_id, user_id, rating, review, created_at, 'Room' AS type 
                FROM room_reviews 
                ORDER BY created_at DESC
            ";
            $data = mysqli_query($con, $q);

            $i = 1;

            // Loop through the combined data
            while ($row = mysqli_fetch_assoc($data)) {
                echo <<<review
                <tr>
                    <td>$i</td>
                    <td>$row[reservation_id]</td>
                    <td>$row[user_id]</td>
                    <td>$row[rating]</td>
                    <td>$row[review]</td>
                    <td>$row[created_at]</td>
                    <td>
                      <a href='?del=$row[id]&type=$row[type]' class='btn btn-sm rounded-pill btn-danger mt-2'>Delete</a>
                    </td>
                </tr>
                review;
                $i++;
            }
            ?>
        </tbody>
    </table>
</div>


<?php
if (isset($_GET['del']) && isset($_GET['type'])) {
    $id = intval($_GET['del']);
    $type = $_GET['type']; // Dapat itong 'Function Room' o 'Room'

    if (deleteReview($con, $id, $type)) {
        echo "<script>alert('Review deleted successfully!'); window.location.href = '#';</script>";
    } else {
        echo "<script>alert('Failed to delete review.'); window.location.href = '#';</script>";
    }
}
?>






          </div>
        </div>
    </div>
  

    <?php require ('inc/script.php'); ?>


</body>
</html>