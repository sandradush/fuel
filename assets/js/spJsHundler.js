
$(document).ready(function(){

	function userCanGetLogin(){

		$(".btn-btnForUser").on("click",function(){
			
			let username  	  = $(".userAssignedUsername").val();
			let userPassword  = $(".userAssignedPassword").val();

			if (username  =="") {
				$('.userAssignedUsername-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Your Username Is Required</b></i></center> </div> ");
	            window.setTimeout(function() {
	            $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
	            $(this).remove(); 
	            });
	            }, 2500);
				return false;
			}
			if (userPassword  =="") {
				$('.userAssignedPassword-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Your Password Is Required</b></i></center> </div> ");
	            window.setTimeout(function() {
	            $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
	            $(this).remove(); 
	            });
	            }, 2500);
				return false;
			}

			if (username != "" && userPassword != "") {

				$.ajax({
					method : "POST",
					url : "spHundler.php?brilliant=userCanGetLogin",
					cache:true,
                  	dataType:"json",
					data: {
						username : username,
						userPassword : userPassword,
					},
					
					success : function(response){
						console.log("Response received:", response);
						
						if (!response || typeof response !== 'object') {
							console.error("Invalid response format:", response);
							$('.customized-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Server Error: Invalid Response</b></i></center> </div> ");
							window.setTimeout(function() {
								$("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
									$(this).remove(); 
								});
							}, 2500);
							return;
						}

						let respMsgStatus  = response.status;
						let respLoginKind  = response.loginType;
						
						if (respMsgStatus  == "welcome_dear") {

							if (respLoginKind  == "Supervisor") {
								 $(".btnCover").hide();
								 $(".btn-btnForUser").hide();
				                 $(".customized-message").html("<center><div class='mb-3'></div><img src='icon/Loader/loader2.gif' height='40px' width='40px' style='border-radius:100px;'><br> <b class='text text-dark' style='font-size:15px;text-shadow: 6px 8px 8px #000000;'> Please Wait...</b></center>");
				                  setTimeout(function() {
				                  	window.location.href = 'supervisor/supervisorDashboard.php';
				                  }, 4000);
							} else if (respLoginKind  == "Pump Attendant") {
							     $(".btnCover").hide();
								 $(".btn-btnForUser").hide();
				                 $(".customized-message").html("<center><div class='mb-3'></div><img src='icon/Loader/loader6.gif' height='40px' width='40px' style='border-radius:100px;'><br> <b class='text text-dark' style='font-size:15px;text-shadow: 6px 8px 8px #000000;'> Please Wait...</b></center>");
				                  setTimeout(function() {
				                  	window.location.href = 'user/userDashboard.php';
				                  }, 4000);	
							}
						
						} else if(respMsgStatus  == "Ooops_Oops") {
							$('.customized-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Ooops Invalid Credential</b></i></center> </div> ");
				            window.setTimeout(function() {
				            $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
				            $(this).remove(); 
				            });
				            }, 2500);
						} else {
							console.log("Unexpected status:", respMsgStatus);
						}
					},
					error: function(xhr, status, error) {
						console.error("AJAX Error:", error, xhr.responseText);
						$('.customized-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Connection Error: Please try again</b></i></center> </div> ");
						window.setTimeout(function() {
							$("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
								$(this).remove(); 
							});
						}, 2500);
					}
				});
			}
		});

	}

	function fetchDatRegardOnTheFuel(){
		$(".cConsumedFuel").on("change",function(){
			let fuelGetConsumed  = $(this).val();
			let cRfidCard  		 = $(".cRfidCard").val();
			let cFullName  		 = $(".cFullName").val();
			let cPhone  		 = $(".cPhone").val();
			let cEmail  		 = $(".cEmail").val();
			let cVehicle  		 = $(".cVehicle").val();
			let cPlateNumber  	 = $(".cPlateNumber").val();
			let strValidate 	 = /^[a-zA-Z\s]*$/;
			let numberValidate   = /^[0-9]/;

			if (cRfidCard  == ""){
				$('.cRfidCard-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>RFID Card Is Required</b></i></center> </div> ");
				window.setTimeout(function() {
					$("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
					$(this).remove(); 
				});
				}, 2500);
				return false;
			}
			if (cFullName  == "") {
			  $('.cFullName-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Client Full Name Is Required</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if (!cFullName.match(strValidate)) {
			  $('.cFullName-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Client Names Must Be String Only</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if(cPhone  == "") {
			  $('.cPhone-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Client Phone Number Is Required</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if(!cPhone.match(numberValidate)){
			  $('.cPhone-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Client Phone Number Must Be Integer Only</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if(cPhone.length < 10){
			  $('.cPhone-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;font-size:14px'><center><i> <b>Too Few Client Phone Number  At Least 10 Digit</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if(cPhone.length > 10){
			  $('.cPhone-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;font-size:14px'><center><i> <b>Too High  Client Phone Number  At Least 10 Digit</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if(cVehicle  == "Select Client Vehicle"){
			  $('.cVehicle-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Please Select Client Vehicle</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if(cEmail  == ""){
			  $('.cEmail-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Client Email Is Required</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if(cVehicle  == "Select Client Vehicle"){
			  $('.cVehicle-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Please Select Client Vehicle</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if (cPlateNumber == "") {
			  $('.cPlateNumber-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Please Enter Client Plate Number</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  return false;
			}if (fuelGetConsumed == "Select Fuel Consumed") {
			  $('.cConsumedFuel-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>Please Select Consumed Fuel</b></i></center> </div> ");
			  window.setTimeout(function() {
			  $("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
			  $(this).remove(); 
			  });
			  }, 2500);
			  $(".fuelInfo").hide();
			  return false;
			}else{
				$(".fuelInfo").show();
				$.ajax({
					method : "POST",
					url : "../spHundler.php?brilliant=fetchAllDataRegardingToTheFuel",
					data : {
						fuelGetConsumed : fuelGetConsumed
					},
					success : function(response){
					  $(".fuelInfo").html(response);
					}
				});
			}
		});
	}

	function fetchDatRegardOnTheCard(){
		$(".cRechargeCard").on("input",function(){
			let cRechargeCard = $(".cRechargeCard").val();
			console.log(cRechargeCard);
			if (cRechargeCard  == ""){
				$('.cRechargeCard-message').html("<div class='mb-2'></div><div class='alert alert-danger animated shake' id='sams1' style='height:45px;'><center><i> <b>RFID Card Is Required</b></i></center> </div> ");
				window.setTimeout(function() {
					$("#sams1").fadeTo(2000, 0).slideUp(2000, function(){
					$(this).remove(); 
				});
				}, 2500);
				return false;
			}else{
				$(".rechargeInfo").show();
				$.ajax({
					method : "POST",
					url : "../spHundler.php?brilliant=fetchAllDataRegardingToTheCard",
					data : {
						cRechargeCard : cRechargeCard
					},
					success : function(response){
					  $(".fuelInfo").html(response);
					}
				});
			}
		});
	}

	//  Function Calling

	userCanGetLogin();
	fetchDatRegardOnTheFuel();
	fetchDatRegardOnTheCard();
});


function fetchTappedCardData(){
	$.ajax({
		url: "../spHundler.php?brilliant=fetchTappedCardData",
		type: "GET",
		// contentType: "application/json",
		dataType: "json",
		// data: JSON.stringify({ key: "value" }),
		success: function(response) {
			if(!response || response.rfid == "") return fetchTappedCardData();
			console.log(response);
			$(".cRechargeCard").val(response[1] && response[1]);
			$(".cCardBalance").val(response['balance'] && response['balance']+' RWF');
			$(".cRfidCard").val(response[1] && response[1]);
			$(".cFullName").val(response[3] && response[3]);
			$(".cPhone").val(response[4] && response[4]);
			$(".cEmail").val(response[5] && response[5]);
			$(".cVehicle").val(response[6] && response[6]);
			$(".cPlateNumber").val(response[7] && response[7]);
			// Select the element
			const element = document.getElementById('cRechargeCard');

			if (element !== null && response[1]){
				$(".rechargeInfo").show();
				$.ajax({
					method : "POST",
					url : "../spHundler.php?brilliant=fetchAllDataRegardingToTheCard",
					data : {
						cRechargeCard : response[1]
					},
					success : function(response){
					  $(".rechargeInfo").html(response);
					}
				});
			}
			return fetchTappedCardData();
		},
		error: function(xhr, status, error) {
			console.error("Error:", error);
			fetchTappedCardData();
		}
	});
	
}