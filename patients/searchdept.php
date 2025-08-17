<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php 
include('header1.php');
?>


<div class="plans-section" id="rooms">
  <div class="container">


    <?php
     if (isset($_SESSION['pid'])) {

      $name = $_SESSION['pid'];
      ?>

      <h7 class="title-w3-agileits title-black-wthree"><?php //echo $name ?></h7>

    <?php } ?>


    <h3 class="title-w3-agileits title-black-wthree">Department Selecting</h3>
    <div class="priceing-table-main">
      <?php

      $q = "select * from dept where status=1";

      $info = $dao->query($q);

      $i = 0;
      while ($i < count($info)) {
        $s = $info[$i]["dimage"];
        ?>


        <div class="container">
          <div class="row">
            <?php foreach ($info as $i => $item): ?>
              <!-- Card -->
              <div class="col-md-4 mb-4">
                <div class="card" style="width: 18rem; margin: 50px;"> <!-- Add margin around the card -->
                  <img style="width:287px; height:200px" src="<?php echo BASE_URL . "uploads/" . $item["dimage"]; ?>"
                    alt=" " class="img-responsive" />
                  <div class="card-body">
                    <h5 class="card-title"><?php echo $item["dname"]; ?></h5>


                    <a href="searchdoc.php?id=<?= $info[$i]["did"] ?>" class="btn btn-primary">Select</a>

                    
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>





        <?php
        $i++;
      } ?>
      <div class="clearfix"> </div>
    </div>
  </div>
</div>


<?php include("footer.php"); ?>