<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" rel="stylesheet"> <!-- Font Awesome -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }

        /* Loading animation */
        .loader {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 2s linear infinite;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
            display: none;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Hide the page content until fully loaded */
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            max-width: 500px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            position: relative;
            opacity: 0;
            transition: opacity 0.5s;
        }

        h1 {
            color: green;
            text-align: center;
        }

        .details {
            margin: 20px 0;
        }

        .details p {
            font-size: 18px;
            margin: 10px 0;
        }

        .print-button {
            display: block;
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .print-button:hover {
            background-color: #45a049;
        }

        .icon-success {
            font-size: 60px;
            color: green;
            text-align: center;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <!-- Loading animation -->
    <div class="loader" id="loader"></div>

    <!-- Page content -->
    <div class="container" id="pageContent">
        <?php
        if (isset($_SESSION['pid'])) {
            $name = $_SESSION['pid'];
        }
        ?>

        <?php
        $q = "SELECT * FROM booking_table, doc_table, slot_table, dept
              WHERE booking_table.docid = doc_table.docid 
              AND booking_table.slotid = slot_table.slotid 
              AND booking_table.did = dept.did
              ORDER BY bid DESC LIMIT 1";
        $info = $dao->query($q);
        $item = $info[0]; // Assuming the query returns at least one row
        ?>

        <!-- Payment successful icon -->
        <i class="fas fa-check-circle icon-success"></i>

        <h1>Payment Successful!</h1>
        <div class="details" id="billDetails">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px;"><strong>Booking ID:</strong></td>
                    <td style="padding: 8px;"><?php echo $item["bid"]; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>Doctor Name:</strong></td>
                    <td style="padding: 8px;"><?php echo $item["docname"]; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>Slot:</strong></td>
                    <td style="padding: 8px;"><?php echo $item["slotname"]; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>Department:</strong></td>
                    <td style="padding: 8px;"><?php echo $item["dname"]; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>Booking Date:</strong></td>
                    <td style="padding: 8px;"><?php echo $item["cdate"]; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>Appointment Date:</strong></td>
                    <td style="padding: 8px;"><?php echo $item["adate"]; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>Fees:</strong></td>
                    <td style="padding: 8px;"><?php echo $item["price"]; ?></td>
                </tr>
            </table>
        </div>

        <button class="print-button" onclick="window.print()">Print Details</button>
        <button class="print-button" onclick="window.location.href='searchdept.php'">Go to Home</button>
        

    </div>

    <script>
        // Show the loader when the page starts loading
        document.getElementById("loader").style.display = "block";

        // Hide the loader and show the content once the page is fully loaded
        window.onload = function() {
            document.getElementById("loader").style.display = "none";
            document.getElementById("pageContent").style.opacity = 1;
        };
    </script>
</body>

</html>
