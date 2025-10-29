$(document).ready(function(){
	$('#btnLogin').click(function(){
		$('#usern').removeClass('is-invalid');
		$('#passn').removeClass('is-invalid');
		$('.uerr').html('');
		$('.perr').html('');
		$('.err').html('');
		
		var usern=$.trim($('#usern').val());
		var passn=$.trim($('#passn').val());
		
		if(usern.length === 0){
			$('.uerr').html('<span class="fa fa-exclamation-triangle"></span> Account No./Username is required!');
			$('#usern').addClass('is-invalid').focus();
			return false;
		}
		else if(passn.length === 0){
			$('.perr').html('<span class="fa fa-exclamation-triangle"></span> Password is required!');
			$('#passn').addClass('is-invalid').focus();
			return false;
		}
		else{
			$.ajax({
				url: 		'process.php',
				type: 		'POST',
				dataType:	'html',
				cache:		false,
				data:		'usern='+usern+'&passn='+passn+'&login=login',
				beforeSend: function(){
					$('#btnLogin').html('<img src="account/img/loading.gif" width="16" alt="" /> verifying...').attr('disabled',true);
				},
				success: function(data){ //alert(data);
					$('#btnLogin').html('<span class="fa fa-sign-in-alt"></span> Sign In').attr('disabled',false);
					if(data !== 'success'){
						$('.err').html('<div class="alert alert-danger text-center"><span class="fa fa-exclamation-triangle"></span> Incorrect Account No./Username or Password!</div>');
						$('#usern').focus();
						return false;
					}
					else{
						window.location.href='account/';
					}
				}
			});
		}
	});
	
	
	$('#btnNPass').click(function(){
		$('#usern').removeClass('is-invalid');
		$('#email').removeClass('is-invalid');
		$('.uerr').html('');
		$('.eerr').html('');
		$('.err').html('');
		
		var usern=$.trim($('#usern').val());
		var email=$.trim($('#email').val());
		
		if(usern.length === 0){
			$('.uerr').html('<span class="fa fa-exclamation-triangle"></span> Account No. or Username is required!');
			$('#usern').addClass('is-invalid').focus();
			return false;
		}
		else if(email.length === 0){
			$('.eerr').html('<span class="fa fa-exclamation-triangle"></span> Email Address is required!');
			$('#email').addClass('is-invalid').focus();
			return false;
		}
		else{
			$.ajax({
				url: 		'process.php',
				type: 		'POST',
				dataType:	'html',
				cache:		false,
				data:		'usern='+usern+'&email='+email+'&forget=yes',
				beforeSend: function(){
					$('#btnNPass').html('<img src="account/img/loading.gif" width="16" alt="" /> verifying...').attr('disabled',true);
				},
				success: function(data){
					$('#btnNPass').html('Request new password').attr('disabled',false);
					if(data !== 'success'){
						$('.err').html('<div class="alert alert-danger text-center"><span class="fa fa-exclamation-triangle"></span> Incorrect Account Number or Email Address!</div>');
						$('#usern').focus();
						return false;
					}
					else{
						window.location.href='recover-password.html';
					}
				}
			});
		}
	});
	
	
	
	$('#btnCPass').click(function(){
	    
		$('#passn').removeClass('is-invalid');
		$('#cpassn').removeClass('is-invalid');
		$('.perr').html('');
		$('.cperr').html('');
		$('.err').html('');
		
		
		var passn=$.trim($('#passn').val());
		var cpassn=$.trim($('#cpassn').val());
		
		if(passn.length === 0){
			$('.perr').html('<span class="fa fa-exclamation-triangle"></span> Password is required!');
			$('#passn').addClass('is-invalid').focus();
			return false;
		}
		else if(cpassn.length === 0){
			$('.cperr').html('<span class="fa fa-exclamation-triangle"></span> Confirm Password is required!');
			$('#cpassn').addClass('is-invalid').focus();
			return false;
		}
		else if(passn.length !== cpassn.length){
			$('.cperr').html('<span class="fa fa-exclamation-triangle"></span> Password mis-matched!');
			$('#cpassn').addClass('is-invalid').focus();
			return false;
		}
		else{
		    
			$.ajax({
				url: 		'process.php',
				type: 		'POST',
				dataType:	'text',
				cache:		false,
				data:		'passn='+passn+'&cpassn='+cpassn+'&recover=yes',
				beforeSend: function(){
					$('#btnCPass').html('<img src="account/img/loading.gif" width="16" alt="" /> Updating...').attr('disabled',true);
				},
				success: function(data){
					$('#btnCPass').html('Change password').attr('disabled',false);
					  var v = data.toLowerCase();
                      var found = v.indexOf('success') > -1;
    
					// handle errors
					if(found){
						window.location.href='login.html';
					}
					else if(data === 'incorrect'){
						$('.err').html('<div class="alert alert-danger text-center"><span class="fa fa-exclamation-triangle"></span> Oops! Your account does not exists!'+data+'</div>');
						$('#cpassn').focus();
						return false;
					}
					else{
						$('.err').html('<div class="alert alert-danger text-center"><span class="fa fa-exclamation-triangle"></span> '+data+'</div>');
						$('#cpassn').focus();
						return false;
					}
				}
			}).fail(function(data){
			    $('#btnCPass').html('Change password').attr('disabled',false);
			    $('.err').html('<div class="alert alert-danger text-center"><span class="fa fa-exclamation-triangle"></span> '+data+'</div>');
				$('#cpassn').focus();
				return false;
			});
		}
	});
	
});
