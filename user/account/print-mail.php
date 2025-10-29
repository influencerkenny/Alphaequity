<?php require_once('../admin/conf/config.inc.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="keywords" content="<?=$sitekeywords?>">
  <meta name="description" content="<?=$sitedesc?>">

  <title>Print Mail</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../css/font-awesome.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="css/adminlte.min.css">
  <link rel="stylesheet" href="../css/font-size.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <link rel="icon" href="../assets/img/favicon.png">

  <style type="text/css">
    @media print{
      body{
        background-color: none !important;
        background: none !important;
      }
      .cbody{
        padding: 0px !important;
      }
      .plink{
        display: none !important;
      }
    }
  </style>
</head>
<body onload="javascript: window.print();" class="text-white">
  <img src="../assets/img/<?=$lightlogo?>" class="logo-text p-2" alt="" style="height: 75px;">
  <br><br>
  <!-- Content Wrapper. Contains page content -->
  <div class="cbody pl-md-5 pr-md-5">
    <!-- Main content -->
    <section class="content text-white">
      <div class="row">
        <div class="col-md-12">
           <div class="card-body bg-white">
              <?php 
                $ref=clean($_REQUEST['ref']);
                $sqm=$cons->query("SELECT * FROM mailbox WHERE id='$ref'") or die($cons->error);
                $rom=$sqm->fetch_assoc();
              ?>

              <div class="mailbox-read-info">
                <h5 class="font-weight-bold"><?=sentence($rom['subject'])?></h5>
                <h6><b>From:</b> <?=lower($rom['email'])?>
                  <span class="mailbox-read-time float-right">
                    <?=formatOutput($rom['mdatetime'])?>
                  </span>
                </h6>
              </div>

              <div class="mailbox-read-message">
                <?=html_entity_decode($rom['message'])?>
              </div>
            </div>
            <!-- /.card-body -->

        </div>

        <div class="card-footer fixed-bottom text-center plink">
          <div class="mailbox-controls">
            <!-- Check all button -->
            <div class="btn-group">
              <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.close();"><i class="fa fa-times-circle"></i> Close</button>
              <button type="button" class="btn btn-info" onclick="javascript: window.print();"><i class="fa fa-print"></i> Print</button>
            </div>
            <!-- /.float-right -->
          </div>
        </div>

        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>

</body>
</html>