<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php
include('header1.php');
?>


<div class="plans-section" id="rooms">
    <div class="container">
        <div class="plans-section" id="rooms">
            <div class="container">
                <?php
                if (isset($_SESSION['pid'])) {
                    $name = $_SESSION['pid'];
                } ?>
                <h3 class="title-w3-agileits title-black-wthree">Select Your Doctor</h3>
                <div class="priceing-table-main">
                    <?php

                    $cid = $_GET['id'];
                    $_SESSION['did'] = $cid;

                    $q = "select * from doc_table where status=1 and did=" . $cid;

                    $info = $dao->query($q);
                    if ($info == null) {
                        echo "<script>alert('No Doctors Found')
                        window.location.href = 'searchdept.php';
                        </script>";

                    } else {

                        $i = 0;
                        while ($i < count($info)) {
                            $s = $info[$i]["docimage"];
                            ?>


                            <div class="container">
                                <div class="row">
                                    <?php foreach ($info as $i => $item): ?>
                                        <!-- Card -->
                                        <div class="col-md-4 mb-4">
                                            <div class="card" style="width: 18rem; margin: 50px;">
                                                <!-- Add margin around the card -->
                                                <img style="width:287px; height:200px"
                                                    src="<?php echo BASE_URL . "uploads/" . $item["docimage"]; ?>" alt=" "
                                                    class="img-responsive" />
                                                <div class="card-body">
                                                    <h5 class="card-title"><?php echo $item["docname"]; ?></h5>
                                                    <a href="bookingpart1.php?id=<?= $info[$i]["docid"] ?>"
                                                        class="btn btn-primary">Select</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>





                            <?php
                            $i++;
                        }
                    } ?>
                    <div class="clearfix"> </div>
                </div>
            </div>
        </div>



        <?php include("footer.php"); ?>