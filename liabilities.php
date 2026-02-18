<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/link.php'); ?>
  <title><?php echo $settings_r['site_title'] ?> Banquet</title>

  <style>
    /* Elegant Table Styling */
    .table-container {
        max-height: 700px;
        overflow-y: auto;
        position: relative;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin: 20px 0;
        background: #fff;
    }

    .table {
        margin-bottom: 0;
        background: #fff;
        width: 100%;
    }

    .table-header {
        position: sticky;
        top: 0;
        background: linear-gradient(45deg, #dc3545, #c82333);
        color: white;
        z-index: 1000;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-header th {
        padding: 15px;
        border: none;
        text-align: center;
        font-size: 0.9rem;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .table td {
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #dee2e6;
        color: #495057;
        font-size: 0.9rem;
        text-align: center;
    }
  </style>
</head>
<body class="bg-light">
  <?php require('inc/header.php'); ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">Liabilities</h2>
    <br>
    <div class="container">
        <div class="row">
            <?php
            $conn = new mysqli("localhost", "root", "", "hostelweb");
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $user_id = $_SESSION['uId'] ?? null;
            if (!$user_id) {
                echo "Please log in to view your liabilities.";
                exit;
            }
            
            $sql = "SELECT * FROM liabilities WHERE user_id = ? ORDER BY date_created DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            ?>

            <div class="table-container">
                <table class="table table-hover table-bordered">
                    <thead class="table-header">
                        <tr>
                            <th>#</th>
                            <th>Reservation No</th>
                            <th>Name</th>
                            <th>Amount</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $i = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $i . "</td>";
                                echo "<td>" . htmlspecialchars($row['reservation_no']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>₱" . number_format($row['amount'], 2) . "</td>";
                                echo "<td>" . htmlspecialchars($row['notes']) . "</td>";
                                echo "</tr>";
                                $i++;
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No liabilities found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <?php $conn->close(); ?>
        </div>
    </div>
</div>

  <?php require('inc/footer.php'); ?>
</body>
</html>
