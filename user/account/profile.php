<?php 
  if(isset($_POST['btnUpload'])){
    $logo=clean($_FILES['tlogo']['name']);
    $ref=clean($_POST['ref']);

    if(!empty($logo)){
      $ext=pathinfo(clean($_FILES['tlogo']['name']), PATHINFO_EXTENSION);
      if(lower($ext) != 'jpg' && lower($ext) != 'png' && lower($ext) != 'gif'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Passport Format!
                             </div>';
          $res['status']='error';
          $res['message']='Invalid Passport Format!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./profile";</script>');
      }
      else{
        if(!empty($ref)){
          $fpath = str_replace('/', '', str_replace(' ','_', str_replace('@','',$rowu->userid))).'_'.$ref.'.'.$ext;
          if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/users/'.$fpath)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Passport could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']=upper('Passport could not be uploaded!');

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./profile";</script>');
          }
          else{
            $sqw=$cons->query("UPDATE users SET 
              passport='$fpath', 
              updated_at=NOW() 
              WHERE id='$ref'
            ");

            if($sqw){
              $message = 'Hi '.explode(' ', $rowu->fullname)[1].', 
                          <p>Your Profile Photo has been updated successfully!</p>
                          <p>NOTE: If you did NOT perform this action, kindly reachout to our customercare at '.$sitemail.' imediately.</p>
                          Thank you for using '.$sitetitle;

              $sqa=$cons->query("INSERT INTO notifications SET 
                userid='$rowu->userid',
                subject='Profile Updated',
                description='$message',
                note_type='4',
                created_at=NOW(), 
                status='0'
              ");

              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Passport has been updated successfully!
                                 </div>';
              $res['status']='success';
              $res['message']=upper('Passport has been updated successfully!');

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./profile";</script>');
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Passport could not be updated!
                                 </div>';
              $res['status']='error';
              $res['message']=upper('Passport could not be updated');

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./profile";</script>');
            }
          }
        }
        else{
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid user account!
                               </div>';
            $res['status']='error';
            $res['message']=upper('Invalid user account!');

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./profile";</script>');
        }
      }
    }
    else{
	    $_SESSION['alert']='<div class="alert alert-danger">
	                          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
	                          <i class="fas fa-info-circle mr-3 mb-1"></i> Passport is required!
	                       </div>';
	    $res['status']='error';
	    $res['message']=upper('Passport is required!');

	    $_SESSION['msg']=$res;
	    die('<script>window.location.href="./profile";</script>');
    }
  }


 if(isset($_POST['btnAddress'])){
    $street=trim(addslashes($_POST['street']));
    $ref=clean($_POST['ref']);

    if(empty($ref)){
	    $_SESSION['alert']='<div class="alert alert-danger">
	                          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
	                          <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid user account!
	                       </div>';
	    $res['status']='error';
	    $res['message']=upper('Invalid user account!');

	    $_SESSION['msg']=$res;
	    die('<script>window.location.href="./profile";</script>');
    }
    else{
    	$sqw=$cons->query("UPDATE users SET 
    		contact_address='$street',
    		updated_at=NOW() 
    		WHERE id='$ref'
    	");

        if($sqw){
          //////////////RECEIVER NOTE
          $message = 'Hi '.explode(' ', $rowu->fullname)[1].', 
                      <p>Your Profile Street Address has been updated successfully!</p>
                      <p>NOTE: If you did NOT perform this action, kindly reachout to our customercare at '.$sitemail.' imediately.</p>
                      Thank you for using '.$sitetitle;

          $sqa=$cons->query("INSERT INTO notifications SET 
            userid='$rowu->userid',
            subject='Profile Updated',
            description='$message',
            note_type='4',
            created_at=NOW(), 
            status='0'
          ");

          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Street Address has been updated successfully!
                             </div>';
          $res['status']='success';
          $res['message']=upper('Street Address has been updated successfully!');

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./profile";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Street Address could not be updated!
                             </div>';
          $res['status']='error';
          $res['message']=upper('Street Address could not be updated');

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./profile";</script>');
        }
    }
 }



?>
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3>Profile</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Profile</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <!-- <div class="card-header">
                <h3 class="card-title font-weight-bold">My Profile</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div> -->
              <!-- /.card-header -->
              <div class="card-body">
	            <?php if(isset($_SESSION['alert'])){
	                echo $_SESSION['alert'];  
	                echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
	                unset($_SESSION['alert']); 
	                unset($_SESSION['msg']); 
	            }?>

                <div class="row">
                  <div class="col-md-6 col-12 col-sm-12">
					<!-- Profile Image -->
					<div class="card card-primary card-outline">
					  <div class="card-body box-profile">
						<div class="text-center">
							<?php if(!is_null($rowu->passport) && !empty($rowu->passport)){?>
								<img class="profile-user-img img-fluid img-circle" src="../assets/img/users/<?=$rowu->passport?>" alt="User profile picture" style="height:150px; width:150px;">
							<?php }else{?>
								<img class="profile-user-img img-fluid img-circle" style="height:150px; width:150px;" src="../assets/img/users/avatar.png" alt="User profile picture">
							<?php }?>
							<button type="button" class="btn btn-info img-circle position-relative shadow-sm border" style="height: 40px; width: 40px; bottom: -50px; left: -35px;" data-toggle="modal" data-target="#modal-upload">
								<i class="ion ion-image"></i>
							</button>	
						</div>

						<h3 class="profile-username text-center"><?=$rowu->fullname?></h3>

						<p class="text-muted text-center text-lg">A/c No.: <?=$rowu->userid?></p>

						<ul class="list-group list-group-unbordered mb-3">
						  <li class="list-group-item">
							<b>BIS/Swift Code</b> <span class="float-right"><?=$rowu->swift_code?></span>
						  </li>
						  <li class="list-group-item">
							<b>Date of Birth</b> <span class="float-right"><?=date('d/m/Y', strtotime($rowu->birthdate))?></span>
						  </li>
						  <li class="list-group-item">
							<b>Gender</b> <span class="float-right"><?=((int)$rowu->gender==2)?'FEMALE':'MALE'?></span>
						  </li>
						  <li class="list-group-item">
							<b>Marital Status</b> <span class="float-right"><?=((int)$rowu->marital_status==2)?'MARRIED':'SINGLE'?></span>
						  </li>
						 <!-- <li class="list-group-item">-->
							<!--<b>Reg. Date</b> <span class="float-right"><?=(date('d/m/Y', strtotime($rowu->created_at)))?></span>-->
						 <!-- </li>-->
						  <li class="list-group-item border-bottom-0">
							<b>Status</b> <span class="float-right"><?=((int)$rowu->status==1)?'<i class="fas fa-circle text-success"></i> ACTIVE ':'<i class="fas fa-circle text-danger"></i> INACTIVE '?></span>
						  </li>
						</ul>
					  </div>
					</div>
                </div>
				  
                <div class="col-md-6 col-12 col-sm-12">
					<div class="card card-primary">
					  	<div class="card-header">
							<h3 class="card-title">CONTACT INFO</h3>
					  	</div>
					  	<div class="card-body">
							<ul class="list-group list-group-unbordered mb-3">
							  	<li class="list-group-item border-top-0">
									<b><i class="fas fa-envelope mr-1"></i> Email Address</b> <soan class="float-right"><?=$rowu->email?></span>
							  	</li>
							  	<li class="list-group-item">
									<b><i class="fas fa-phone mr-1"></i> Phone No.</b> <span class="float-right"><?=$rowu->phone?></span>
							  	</li>

							  	<li class="list-group-item">
									<b><i class="fas fa-map-marker mr-1"></i> Country</b> <span class="float-right"><?=$rowu->county?></span>
							  	</li>

							  	<li class="list-group-item">
									<b><i class="fas fa-map-marker mr-1"></i> State/Province</b> <span class="float-right"><?=$rowu->province?></span>
							  	</li>

							  	<li class="list-group-item">
									<b><i class="fas fa-car mr-1"></i> City</b> <span class="float-right"><?=$rowu->town?></span>
							  	</li>

							  	<li class="list-group-item border-bottom-0">
									<b><i class="fas fa-bicycle mr-1"></i> Street Address</b> <span class="float-right"> <a href="javascript: void(0);" class="ml-2" title="Edit Street" id="busAddress" data-toggle="modal" data-target="#addressModal"><i class="fa fa-edit"></i></a></span>
									<p class="mb-0"><a><?=sentence($rowu->contact_address)?></a></p> 
							  	</li>
							</ul>
					  	</div>
					</div>
				</div>


                </div>
                <!-- /.row -->
              </div>
              <!-- ./card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->

      </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->






	<div class="modal fade" id="addressModal">
		<div class="container">
			<div class="vertical-space-85"></div>
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="post" name="addressform" id="addressform">
						<div class="modal-header">
							<h5>Edit Street</h5>
							<button class="button button-rounded  close" data-dismiss="modal">&times;</button>
						</div>
						<div class="modal-body">
							<div class="row">
								<div class="form-group col-md-12">
									<label>Street Address</label>
									<input type="text" name="street" id="street" class="form-control rounded-0" placeholder="Ex: No. 32, Williams Street" required="required" value="<?=$rowu->contact_address?>">
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<input type="hidden" name="ref" id="ref" value="<?=$rowu->id?>">
							<button type="submit" class="btn btn-info rounded-0 h-54" name="btnAddress">
								Update <i class="fa fa-edit"></i>
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>



   	<div class="modal fade" id="modal-upload">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" id="form-add" enctype="multipart/form-data">
              <div class="modal-header">
                <h4 class="modal-title">UPLOAD PASSPORT</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12 mb-5 text-center">
                    <label>Photo</label>
                    <div class="input-group justify-content-center">
                      <canvas id="logo-canvas" class="border shadow-sm card-img" style="width: 240px; height: 240px;"></canvas>
                      <img src="" style="width: 240px; height: 240px;" class="card-img rounded border d-none" id="logo-img-x"> 
                      <button type="button" class="input-group-append input-group-text bg-info position-absolute img-circle justify-content-center" style="height: 50px; width: 50px; bottom: -20px; left: 46%; cursor: pointer;" id="imgIconx" onclick="javascript: document.getElementById('tlogo').click();">
                        <i class="fa fa-camera"></i>
                      </button>
                    </div>
                    <input type="file" name="tlogo" id="tlogo" class="form-control rounded-0 d-none" required="required" placeholder="Photo">
                  </div>

                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref" id="ref" value="<?=$rowu->id?>">
                <button type="submit" class="btn btn-info rounded-0 pl-5 pr-5" name="btnUpload" id="btnUpload" disabled="disabled">UPLOAD</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
    </div>


<script type="text/javascript">
	$(document).ready(function(){
		$('#tlogo').change(function(){
		    $('#logo-img-x').addClass('d-none');
		    $('#logo-canvas').removeClass('d-none');
		    var canvas = document.getElementById("logo-canvas");
		    var ctx = canvas.getContext("2d");
		    ctx.clearRect(0, 0, canvas.width, canvas.height);
		    
		    if (this.files && this.files[0]) {
		      var reader = new FileReader();
		  
		      reader.onload = function (e) {
		        var img = new Image();
		        img.src = e.target.result;
		          img.onload = function() {
		          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
		          };

		        $('#btnUpload').attr('disabled', false);
		      };
		  
		      reader.readAsDataURL(this.files[0]);
		    }
		});
	});
</script>