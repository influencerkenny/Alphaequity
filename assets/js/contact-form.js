
 (function ($, window, document, undefined) {
    'use strict';

    var $form = $('#contact-form');

    $('#btnSendEmail').click(function (e) {
         // remove the error class
        var htm=$('#btnSendEmail').html();

        $('.err').html('');
        $('#name').removeClass('is-invalid');
        $('#email').removeClass('is-invalid');
        $('#subject').removeClass('is-invalid');
        $('#message').removeClass('is-invalid');

        // get the form data
        var formData = {
            'contact' 	: 'yes',
            'name' 		: $.trim($('input[name="name"]').val()),
            'email' 	: $.trim($('input[name="email"]').val()),
            'subject' 	: $.trim($('input[name="subject"]').val()),
            'message' 	: $.trim($('textarea[name="message"]').val())
        };

        // process the form
        $.ajax({
            type 		: 'POST',
            url  		: 'process.php',
            data 		: formData,
            dataType 	: 'text',
            //encode 		: true,
			beforeSend: function(){
				$('#btnSendEmail').html('Sending...<i class="fa fa-spinner fa-spin ml-2"></i>').attr('disabled',true);
			},
			success: function(data){ 
				$('#btnSendEmail').html(htm).attr('disabled',false);
				var dat=data.split('~');

				// handle errors
				if (dat[1] !== 'success') {
					if (dat[0] === 'name') {
						$('#name').addClass('is-invalid').focus();
					}
					else if (dat[0] === 'email') {
						$('#email').addClass('is-invalid').focus();
					}
					else if (dat[0] === 'subject') {
						$('#subject').addClass('is-invalid').focus();
					}
					else if (dat[0] === 'message') {
						$('#message').addClass('is-invalid').focus();
					}
					
					$('.err').html('<div class="alert alert-danger text-center"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-exclamation-triangle"></i> '+dat[1]+'!</div>');
					return false;
				} else {
				    /*$('.err').html('<div class="alert alert-danger text-center"><i class="fa fa-exclamation-triangle"></i> Your form can not be processed due to technical issues. Contact us on: +447883186775.</div>');
					return false;*/
					// display success message
					$('.err').html('<div class="alert alert-success text-center"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> Your Message has been sent successfully! Our Team will get back to you within 24hrs. Thank you.</div>');
					$('#name').val('').focus();
					$('#email').val('');
					$('#subject').val('');
					$('#message').val('');
				}
			}
        }).fail(function () {
			$('#btnSendEmail').html(htm).attr('disabled',false);
			$('.err').html('<div class="alert alert-danger text-center"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-exclamation-triangle"></i> <strong>Mail Failed:</strong> Unable to send your mail! Please, try again later. Thank you!</div>');
        });

        e.preventDefault(); 
    });




    $('#sub-form').submit(function (e) {
        e.preventDefault(); 
         // remove the error class
        var htm=$('#btnSub').html(); 

        $('#suberr').html('');
        $('#nlemail').removeClass('is-invalid');

        // get the form data
        var formData = {
            'subscriber': 'yes',
            'email' 	: $.trim($('input[name="nl-email"]').val())
        };

        // process the form
        $.ajax({
            type 		: 'POST',
            url  		: 'process.php',
            data 		: formData,
            dataType 	: 'text',
            //encode 		: true,
			beforeSend: function(){
				$('#btnSub').html('Processing...<i class="fa fa-spinner fa-spin ml-2"></i>').attr('disabled',true);
			},
			success: function(data){ 
				$('#btnSub').html(htm).attr('disabled',false);
				var dat=data.split('~');

				// handle errors
				if (dat[1] !== 'success') {
					if (dat[0] === 'email') {
						$('#nlemail').addClass('is-invalid').focus();
					}
					
					$('#suberr').html('<div class="alert alert-danger text-center"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-exclamation-triangle"></i> '+dat[1]+'!</div>');
					return false;
				} else {
					$('#suberr').html('<div class="alert alert-success text-center"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> You have successfully subscribed to our newsletter! Thank you.</div>');
					$('#nlemail').val('');
				}
			}
        }).fail(function () {
			$('#btnSub').html(htm).attr('disabled',false);
			$('#suberr').html('<div class="alert alert-danger text-center"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-exclamation-triangle"></i> <strong>Mail Failed:</strong> Unable to subscribe to our newsletter! Please, try again later.</div>');
        });

        e.preventDefault(); 
    });

}(jQuery, window, document));
