<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>
<?php
$q = "SELECT COUNT(*) AS total_dept FROM dept WHERE status=1";
$q1 = "SELECT COUNT(*) AS total_doct FROM doc_table WHERE status=1";
$q2 = "SELECT COUNT(*) AS total_patients FROM patient_table ";
$q3 = "SELECT COUNT(*) AS total_bookings FROM booking_table WHERE status=1 or status=3";
$q4 = "SELECT COUNT(*) AS total_feedbacks FROM feedback ";
$q5 = "SELECT SUM(price) AS total_price FROM booking_table";


$info = $dao->query($q);
$info1 = $dao->query($q1);
$info2 = $dao->query($q2);
$info3 = $dao->query($q3);
$info4 = $dao->query($q4);
$info5 = $dao->query($q5);

$item = $info[0]; // Assuming the query returns at least one row
$item1 = $info1[0];
$item2 = $info2[0];
$item3 = $info3[0];
$item4 = $info4[0];
$item5 = $info5[0];

$curdate = date("Y-m-d");

$q6 = "SELECT COUNT(*) AS total_book FROM booking_table WHERE status=1 and adate= '$curdate'";
$info6 = $dao->query($q6);
if ($info6 && count($info6) > 0) {
    $item6 = $info6[0];
    $total_book = $item6['total_book'];
} else {
    $total_book = 0;
}

$q7 = "SELECT COUNT(*) AS total_books FROM booking_table WHERE status=3 and adate= '$curdate'";
$info7 = $dao->query($q7);
if ($info7 && count($info7) > 0) {
    $item7 = $info7[0];
    $total_book1 = $item6['total_book'];
} else {
    $total_book1 = 0;
}


$q8 = "SELECT SUM(price) AS total_price FROM booking_table WHERE status=1 and adate= '$curdate'";
$info8 = $dao->query($q8);

if ($info8 && count($info8) > 0) {
    $item8 = $info8[0];
    $total_price = $item8['total_price'];
} else {
    $total_price = 0;
}

?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>Today's Report </h1>

                <div class="row">


                    <div class="col-sm-6 col-md-4">
                        <div class="card card-stats card-primary card-round">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center">
                                            <i class="fas fa-users"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Total Bookings</p>
                                            <h4 class="card-title"><?php echo $total_book; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="card card-stats card-secondary card-round">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center">
                                            <i class="far fa-check-circle"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Appointment Success</p>
                                            <h4 class="card-title"><?php echo $total_book1; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="card card-stats card-success card-round">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center">
                                            <i class="far fa-check-circle"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Today's total earnings</p>
                                            <h4 class="card-title"><?php echo $total_price; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-body">
                <h1>Dashboard</h1>


                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-secondary">
                            <div class="card-body skew-shadow">
                                <h1><?php echo $item["total_dept"]; ?></h1>
                                <h5 class="op-8">Total No. of Departments</h5>
                                <div class="pull-right">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-secondary">
                            <div class="card-body skew-shadow">
                                <h1><?php echo $item1["total_doct"]; ?></h1>
                                <h5 class="op-8">Total No. of Doctors</h5>
                                <div class="pull-right">

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-secondary">
                            <div class="card-body skew-shadow">
                                <h1><?php echo $item2["total_patients"]; ?></h1>
                                <h5 class="op-8">Total No. of Patients</h5>
                                <div class="pull-right">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-secondary">
                            <div class="card-body skew-shadow">
                                <h1><?php echo $item3["total_bookings"]; ?></h1>
                                <h5 class="op-8">Total No. of Bookings</h5>
                                <div class="pull-right">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-secondary">
                            <div class="card-body skew-shadow">
                                <h1><?php echo $item4["total_feedbacks"]; ?></h1>
                                <h5 class="op-8">Feedbacks Received</h5>
                                <div class="pull-right">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-secondary">
                            <div class="card-body skew-shadow">
                                <h1><?php echo $item5["total_price"]; ?></h1>
                                <h5 class="op-8">Total Earnings</h5>
                                <div class="pull-right">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>