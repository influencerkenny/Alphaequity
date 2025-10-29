<?php 
	
    ///////////////////USER LOGS
    $browse=$browser['name'].' Version: '.$browser['version'];
    $os=upper($browser['platform'].' OS');

    $ip=$_SERVER['REMOTE_ADDR'];
    if(!empty($geoplugin)){
      $city=$geoplugin['geoplugin_city'];
      $country=$geoplugin['geoplugin_countryName'];
      $countrycode=$geoplugin['geoplugin_countryCode'];
      $lat=$geoplugin['geoplugin_latitude'];
      $long=$geoplugin['geoplugin_longitude'];
    }
    else{
      $city='';
      $country='';
      $countrycode='';
      $lat='';
      $long='';
    }

    $sqa=$cons->query("INSERT INTO users_logs SET 
      userid='$rowu->userid',
      user_ip='$ip',
      city='$city',
      country='$country',
      country_code='$countrycode',
      latitude='$lat',
      longitude='$long',
      browser_agent='$browse',
      os='$os',
      activity_description='SIGNED OUT',
      created_at=NOW()
    ");

    ///////////KILL COOKIE
    if(isset($_COOKIE['userid_a'])){
      setcookie('userid_a', null, -1, '/');
    }

    /////////////KILL SESSION
    session_destroy();

?>
      <section class="content py-5">
        <div class="container-fluid">

          <div class="row">
            <div class="col-md-12">

              <div class="card border-0 shadow-none">
                <div class="col-12 col-md-6 offset-md-3">
                  <div class="form-group">
                    <div class="row">
                      <div class="col-12 col-md-12">

                        <div class="alert alert-success text-center mt-4">
                        	<i class="ion ion-log-out fa-4x animated bounceIn"></i><br>
                        	<div class="text-lg animated flash">YOU HAVE SIGNED OUT SUCCESSFULLY!</div>
                        </div>

                        <div class="row mt-3">
                          <div class="col-md-12 col-12 text-center animated slideInDown">
                            Please wait while you are been redirected... <i class="ion ion-load-a fa-spin"></i>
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
      </section>

<script type="text/javascript">
	setTimeout(function(){
		window.location.href='../../admin-login.php';
	}, 2000);
</script>