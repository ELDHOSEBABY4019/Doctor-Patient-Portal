<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>

<?php
// Default query to fetch all bookings
$queryCondition = '1';

// If form is submitted, add date filtering
if (isset($_POST["btn_insert"])) {
    $fromDate = $_POST['fdate'];
    $toDate = $_POST['tdate'];

    if ($fromDate && $toDate) {
        // Modify the query condition to include date range
        $queryCondition .= ' AND adate >= "' . $fromDate . '" AND adate <= "' . $toDate . '"';
    }
}

// Configuration for the table display
$config = array(
    'mid' => true,
    'hiddenfields' => array('mid'),
    'actions_td' => false,
    
);

$join = array(
    'doc_table as dt' => array('dt.docid=s.docid', 'join'),
    'slot_table as sl' => array('sl.slotid=s.slotid', 'join'),
    'dept as dep' => array('dep.did=s.did', 'join')
);

$actions = null;
$fields = array('mid','disease', 'prescription', 'dt.docname', 'dep.dname', 'sl.slotname', 'adate', 'nextap');
$users = $dao->selectAsTable($fields, 'medical_table as s',  $queryCondition,$join, $actions, $config);//table name    
//echo $users;

//$fields = array('bid', 'pt.fname', 'pt.lname', 'dt.docname', 'dep.dname', 'cdate', 'sl.slotname', 'adate');

// Fetch the bookings based on the condition (with or without date filter)
//$users = $dao->selectAsTable($fields, 'booking_table as s', $queryCondition, $join, $actions, $config);

if (!$users) {
    $msg = "Error fetching data.";
}
?>

<span style="color:red;"><?php //echo $msg; ?></span>



<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>All Medical Reports</h1>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            From Date :
                            <input type="date" name="fdate" class="form-control" />
                            <!-- <span style="color:red;"><?php //$validator->error('dob'); ?></span> -->
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            To Date :
                            <input type="date" name="tdate" class="form-control" />
                            <!-- <span style="color:red;"><?php //$validator->error('dob'); ?></span> -->
                        </div>
                    </div>

                    <div class="card-action">
                        <button type="submit" name="btn_insert" class="btn btn-success">Submit</button>
                        <button type="reset" class="btn btn-danger">Cancel</button>
                    </div>
                </form>
                <div class="col-md-12">
                    <!-- Search and Export Buttons -->
                    <input type="text" id="searchInput" class="form-control mb-3 md-4" placeholder="Search..."
                        onkeyup="searchTable()">
                    <!-- <button class="btn btn-primary mb-3" onclick="downloadPDF()">Download PDF</button> -->
                    <table id="dataTable" border="1" class="table" style="margin-top:100px;">
                        <tr>
                            <th>Disease Reason</th>
                            <th>Prescription</th>
                            <th>Doctor Name</th>
                            <th>Department</th>
                            <th>Time Slot</th>
                            <th>Appointment Date</th>
                            <th>Next Appointment</th>
                        </tr>
                        <?php
                        // Display the fetched bookings
                        echo $users;
                        ?>
                    </table>
                </div>
            </div><!-- End row -->
        </div><!-- End container -->
    </div><!-- End container_gray_bg -->



    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.26/jspdf.plugin.autotable.min.js"></script>

    <script>
        // Search Functionality
        function searchTable() {
            const input = document.getElementById("searchInput").value.toUpperCase();
            const table = document.getElementById("dataTable");
            const rows = table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName("td");
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    if (cells[j] && cells[j].innerText.toUpperCase().indexOf(input) > -1) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? "" : "none";
            }
        }

        // Export Table as PDF
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            doc.text("Medical Report", 10, 10);
            doc.autoTable({ html: "#dataTable" });

            doc.save("Medical_Report_Details.pdf");
        }
    </script>