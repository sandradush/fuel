<?php 
	
	include 'connection.php';
	class spClass  extends connection{

		private $conn  = null;
		private $query   = null;
		private $statement   = null;


		public function __construct(){
			try {

				$dbConn  = new connection();
				$this->conn = $dbConn->connectingToServer();
				
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function tryToLoginAsPompiste($username,$userPassword,$loginTypes = null){
			try {
				 $this->query  = "select * from users where userName =? and userPassword=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$username);
				 $this->statement->bindParam(2,$userPassword);
				//  $this->statement->bindParam(3,$loginTypes);
				 $this->statement->execute();
				 
				 if ($this->statement->rowCount() > 0) {
				 	return true;
				 }else{
				 	return false;
				 }

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function tryToLoginAsManager($username,$userPassword){
			try {
				 $this->query  = "select * from spmanager where ManagerUsername =? and ManagerPassword=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$username);
				 $this->statement->bindParam(2,$userPassword);
				 $this->statement->execute();
				 
				 if ($this->statement->rowCount() > 0) {
				 	return true;
				 }else{
				 	return false;
				 }

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		public function tryToLoginAsSupervisor($username,$userPassword){
			try {
				 $this->query  = "select * from users where userName =? and userPassword=? and userRole='supervisor'";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$username);
				 $this->statement->bindParam(2,$userPassword);
				 $this->statement->execute();
				 
				 if ($this->statement->rowCount() > 0) {
				 	return true;
				 }else{
				 	return false;
				 }

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function tryToAccessClientListFor2Days($todayDate,$doneBy){
			try {
				$this->query  = "select * from clients where date =? and doneby=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$todayDate);
				 $this->statement->bindParam(2,$doneBy);
				 $this->statement->execute();
				 $result = $this->statement->fetchAll(PDO::FETCH_ASSOC);
				 return $result ?: [];

			} catch (PDOException $e) {
				error_log("DB Error in tryToAccessClientListFor2Days: " . $e->getMessage());
				return ['error' => 'Database error'];
			}
		}	

		public function tryToAccessRechargeListFor2Days($todayDate,$doneBy){
			try {
				$this->query  = "select recharges.date as date, recharges.cardId as cardId, recharges.previous as previous, recharges.amount as amount, clients.clientNames as clientNames, clients.clientvehicleType as clientvehicleType, clients.clientVehiclePlate as clientVehiclePlate from recharges LEFT JOIN clients on recharges.cardId = clients.rfid where recharges.date =? and recharges.doneby=?  order by recharges.id desc";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$todayDate);
				 $this->statement->bindParam(2,$doneBy);
				 $this->statement->execute();
				 $result = $this->statement->fetchAll(PDO::FETCH_ASSOC);
				 return $result ?: [];

			} catch (PDOException $e) {
				error_log("DB Error in tryToAccessRechargeListFor2Days: " . $e->getMessage());
				return ['error' => 'Database error'];
			}
		}	


		public function tryToAccessClientRecentListoForOurClient($doneBy){
			try {
				$this->query  = "select * from clients where doneby=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$doneBy);
				 $this->statement->execute();
				 $result = $this->statement->fetchAll(PDO::FETCH_ASSOC);
				 return $result ?: [];

			} catch (PDOException $e) {
				error_log("DB Error in tryToAccessClientRecentListoForOurClient: " . $e->getMessage());
				return ['error' => 'Database error'];
			}
		}	


		public function tryToAccessRechargeRecentListoForOurRecharge($doneBy){
			try {
				$this->query  = "select recharges.date as date, recharges.cardId as cardId, recharges.previous as previous, recharges.amount as amount, clients.clientNames as clientNames, clients.clientvehicleType as clientvehicleType, clients.clientVehiclePlate as clientVehiclePlate from recharges LEFT JOIN clients on recharges.cardId = clients.rfid where recharges.doneby=? order by recharges.id desc";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$doneBy);
				 $this->statement->execute();
				 $result = $this->statement->fetchAll(PDO::FETCH_ASSOC);
				 return $result ?: [];

			} catch (PDOException $e) {
				error_log("DB Error in tryToAccessRechargeRecentListoForOurRecharge: " . $e->getMessage());
				return ['error' => 'Database error'];
			}
		}


		public function tryToAccessInformationOfSingleClient($clientId){
			try {
				$this->query  = "select * from clients where clientId  =?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$clientId);
				 $this->statement->execute();
				 $result = $this->statement->fetchAll(PDO::FETCH_ASSOC);
				 return $result ?: [];

			} catch (PDOException $e) {
				error_log("DB Error in tryToAccessInformationOfSingleClient: " . $e->getMessage());
				return ['error' => 'Database error'];
			}
		}


		public function checkIfWhereThereIsAnyClientFor2day($todayDate,$pumpistUsername){
			try {
				$this->query  = "select * from clients where date =? and doneby=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$todayDate);
				 $this->statement->bindParam(2,$pumpistUsername);
				 $this->statement->execute();
				 return $this->statement->rowCount();

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		public function checkIfWhereThereIsAnyRechargeFor2day($todayDate,$pumpistUsername){
			try {
				$this->query  = "select * from recharges where date =? and doneby=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$todayDate);
				 $this->statement->bindParam(2,$pumpistUsername);
				 $this->statement->execute();
				 return $this->statement->rowCount();

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		public function tryToAccessfuelInTheStock($superUsername){
			try {
				 $this->query  = "select * from fuelatsp where fldoneBy=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$superUsername);
				 $this->statement->execute();
				 $result = $this->statement->fetchAll(PDO::FETCH_ASSOC);
				 return $result ?: [];
						
			}catch (PDOException $e) {
				error_log("DB Error in tryToAccessfuelInTheStock: " . $e->getMessage());
				return ['error' => 'Database error'];
			}		
		}	

		public function tryToAccessAllInformationRegardToTheSelectedFuel($fuelName){
			try {
				 $this->query  = "select * from fuelatsp where flName =?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$fuelName);
				 $this->statement->execute();
				 $result = $this->statement->fetchAll(PDO::FETCH_ASSOC);
				 return $result ?: [];
						
			}catch (PDOException $e) {
				error_log("DB Error in tryToAccessAllInformationRegardToTheSelectedFuel: " . $e->getMessage());
				return ['error' => 'Database error'];
			}		
		}	


		public function tryToAccessAllInformationRegardToTheTappedCard($cardId){
			try {
				
				 $this->query  = "SELECT (COALESCE(SUM(r.amount), 0)) AS recharged FROM recharges r WHERE r.cardId = ?";
				//  $this->query  = "SELECT (COALESCE(SUM(r.amount), 0) - COALESCE(SUM(c.total), 0)) AS balance FROM recharges r LEFT JOIN clients c ON c.rfid = r.cardId WHERE r.cardId = ?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$cardId);
				 $this->statement->execute();
				 $recharges  = $this->statement->fetchAll();

				 $this->query  = "SELECT (COALESCE(SUM(c.total), 0)) AS consumed FROM clients c WHERE c.rfid = ?";
				//  $this->query  = "SELECT (COALESCE(SUM(r.amount), 0) - COALESCE(SUM(c.total), 0)) AS balance FROM recharges r LEFT JOIN clients c ON c.rfid = r.cardId WHERE r.cardId = ?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$cardId);
				 $this->statement->execute();
				 $consumed  = $this->statement->fetchAll();

				 $balance = [];
				 $balance[0]['balance'] = $recharges[0]['recharged'] - $consumed[0]['consumed'];
				 
				 return $balance;
						
			}catch (Exception $e) {
				echo $e->getMessage();
			}		
		}		

		public function tryToAddRechargeOnTable($cRechargeCard,$amountRecharged,$balance,$doneBy,$atDate,$pumpAttendantBranch,$pumpAttendantSupervised){
			try {
				 $this->query  = "insert into recharges set cardId=?,previous=?,amount=?,doneby=?,date=?,spBranch=?,supervisorAccount=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$cRechargeCard);
				 $this->statement->bindParam(2,$balance);
				 $this->statement->bindParam(3,$amountRecharged);
				 $this->statement->bindParam(4,$doneBy);
				 $this->statement->bindParam(5,$atDate);
				 $this->statement->bindParam(6,$pumpAttendantBranch);
				 $this->statement->bindParam(7,$pumpAttendantSupervised);
				 
				 if ($this->statement->execute()) {
				 	return true;
				 }else{
				 	return false;
				 }
						
			}catch (Exception $e) {
				echo $e->getMessage();
			}		
		}		

		public function tryToAddNewerClientOnTable($cFullName,$cPhone,$cVehicle,$cPlateNumber,$fuelGetConsumed,$literUserTake,$fuelPrice,$total,$doneBy,$atDate,$pumpAttendantBranch,$pumpAttendantSupervised,$cEmail,$cRfidCard){
			try {
				 $this->query  = "insert into clients set clientNames=?,clientPhone=?,clientvehicleType=?,clientVehiclePlate=?,fuelConsumed=?,fuelLitle=?,fuelPrice=?,total=?,doneby=?,date=?,spBranch=?,supervisorAccount=?,cEmail=?,rfid=?,paymentStatus='payment_approved'";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$cFullName);
				 $this->statement->bindParam(2,$cPhone);
				 $this->statement->bindParam(3,$cVehicle);
				 $this->statement->bindParam(4,$cPlateNumber);
				 $this->statement->bindParam(5,$fuelGetConsumed);
				 $this->statement->bindParam(6,$literUserTake);
				 $this->statement->bindParam(7,$fuelPrice);
				 $this->statement->bindParam(8,$total);
				 $this->statement->bindParam(9,$doneBy);
				 $this->statement->bindParam(10,$atDate);
				 $this->statement->bindParam(11,$pumpAttendantBranch);
				 $this->statement->bindParam(12,$pumpAttendantSupervised);
				 $this->statement->bindParam(13,$cEmail);
				 $this->statement->bindParam(14,$cRfidCard);
				 
				 if ($this->statement->execute()) {
				 	return true;
				 }else{
				 	return false;
				 }
				 

						
			}catch (Exception $e) {
				echo $e->getMessage();
			}		
		}		


		public function tryToUpdateExistingClientOnTable($cFullName,$cPhone,$cVehicle,$cPlateNumber,$fuelGetConsumed,$literUserTake,$fuelPrice,$total,$bookedId){
			try {
				 $this->query  = "update clients set clientNames=?,clientPhone=?,clientvehicleType=?,clientVehiclePlate=?,fuelConsumed=?,fuelLitle=?,fuelPrice=?,total=? where clientId =?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$cFullName);
				 $this->statement->bindParam(2,$cPhone);
				 $this->statement->bindParam(3,$cVehicle);
				 $this->statement->bindParam(4,$cPlateNumber);
				 $this->statement->bindParam(5,$fuelGetConsumed);
				 $this->statement->bindParam(6,$literUserTake);
				 $this->statement->bindParam(7,$fuelPrice);
				 $this->statement->bindParam(8,$total);
				 $this->statement->bindParam(9,$bookedId);

				 if ($this->statement->execute()) {
				 	return true;
				 }else{
				 	return false;
				 }
				 

						
			}catch (PDOException $e) {
				error_log("DB Error in tryToUpdateExistingClientOnTable: " . $e->getMessage());
				return false;
			}		
		}


		public function selectAllInformationForPumpAttendant($pumpAttendant){
			try {
				 $this->query  = "select * from users where userName =?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$pumpAttendant);
				 $this->statement->execute();
$arrayOfPumpAttendant  = $this->statement->fetch(PDO::FETCH_ASSOC);
				 return $arrayOfPumpAttendant;
			} catch (Exception $e) {
				// Return empty array instead of echoing to prevent breaking JSON output
				return array();
			}
		}		

		public function reduceTankAfterGivingClientFuel($fuelRemaining,$FuelName,$fuelAddedBy){
			try {
				 $this->query  = "update fuelatsp set flRemaining=? where flName  =? and fldoneBy=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$fuelRemaining);
				 $this->statement->bindParam(2,$FuelName);
				 $this->statement->bindParam(3,$fuelAddedBy);
				 if ($this->statement->execute()) {
				 	return true;
				 }else{
				 	return false;
				 }
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function tryToDeleteClientFromTheSystem($clientId){
			try {
				 $this->query  = "delete from clients where clientId	=?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$clientId);
				 if ($this->statement->execute()) {
				 	return true;
				 }else{
				 	return false;
				 }
			} catch (PDOException $e) {
				error_log("DB Error in tryToDeleteClientFromTheSystem: " . $e->getMessage());
				return false;
			}
		}	


		public function tryToApproveClientPayment($clientId){
			try {
				 $this->query  = "update clients set paymentStatus='payment_approved' where clientId =?";
				 $this->statement  = $this->conn->prepare($this->query);
				 $this->statement->bindParam(1,$clientId);
				 if ($this->statement->execute()) {
				 	return true;
				 }else{
				 	return false;
				 }
			} catch (PDOException $e) {
				error_log("DB Error in tryToApproveClientPayment: " . $e->getMessage());
				return false;
			}
		}

		public function tryToAccessFuelTank($supervisorName){
			try {
				$this->query  = "select * from fuelatsp  where fldoneBy =?";
				$this->statement  = $this->conn->prepare($this->query);
				$this->statement->bindParam(1,$supervisorName);
				$this->statement->execute();
				$arrayOfFuels  = array();

				while ($data  = $this->statement->fetchAll()) {
					$arrayOfFuels  = $data;
				}
				return $arrayOfFuels;

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		// public function tryToAccessFuelTank($supervisorName){
		// 	try {
		// 		  $this->query  = "select * from fuelatsp where fldoneBy=?";
		// 		  $this->statement  = $this->conn->prepare($this->query);
		// 		  $this->statement->bindParam(1,$supervisorName);
		// 		  $this->statement->execute();
		// 	  $arrayOfFuels  = array();

		// 	  while ($data  = $this->statement->fetchAll()) {
		// 	  	$arrayOfFuels  = $data;
		// 	  }
		// 	  return $arrayOfFuels;

		// 	} catch (Exception $e) {
		// 		echo $e->getMessage();
		// 	}
		// }


		public function didThePompisteMarkTheRemainigOIfToDayAttendance($fuelName,$date,$user,$userBranch){
			try {

				  $this->query  = "select * from remaaining where fuelName=? and date=? and user=? and spBranch=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$fuelName);
				  $this->statement->bindParam(2,$date);
				  $this->statement->bindParam(3,$user);
				  $this->statement->bindParam(4,$userBranch);
				  $this->statement->execute();

				  return $this->statement->rowCount();
				  
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function markThePomisteThatSheOrHeMarkToDayRemanining($fuelName,$Quantity,$date,$totalAmount,$user,$userBranch){
			try {
				  $this->query  = "insert into remaaining set fuelName=?,Quantity=?,date=?,totalAmount=?,user=?,spBranch=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$fuelName);
				  $this->statement->bindParam(2,$Quantity);
				  $this->statement->bindParam(3,$date);
				  $this->statement->bindParam(4,$totalAmount);
				  $this->statement->bindParam(5,$user);
				  $this->statement->bindParam(6,$userBranch);
				  

				 if ($this->statement->execute()) {
				 	return true;
				 }else{
				 	return false;
				 }


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		public function tryToFetchToDaysDataBasedOnFuelsSoldedByUser($fuelName,$date,$user,$userBranch){
			try {
				  $this->query  = "select * from clients where fuelConsumed=? and date=? and doneby=? and spBranch=? and paymentStatus='payment_approved'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$fuelName);
				  $this->statement->bindParam(2,$date);
				  $this->statement->bindParam(3,$user);
				  $this->statement->bindParam(4,$userBranch);
				  $this->statement->execute();

				  $arrayOfFuel  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		



		public function didYouToDaySellToDayThisFuel($fuelName,$date,$user){
			try {
				  $this->query  = "select * from clients where fuelConsumed=? and date=? and  doneby=? and paymentStatus='payment_approved'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$fuelName);
				  $this->statement->bindParam(2,$date);
				  $this->statement->bindParam(3,$user);
				  $this->statement->execute();
				  return $this->statement->rowCount();


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectPremiumFuelLeftedInTheTankYestraday($yesrdayDate,$user){
			try {

				  $this->query  = "select * from remaaining where date=? and  user=?  and fuelName='Premium'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$yesrdayDate);
				  $this->statement->bindParam(2,$user);
				  $this->statement->execute();

				  $arrayOfFuel  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectDieselFuelLeftedInTheTankYestraday($yesrdayDate,$user){
			try {

				  $this->query  = "select * from remaaining where date=? and  user=?  and fuelName='Diesel'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$yesrdayDate);
				  $this->statement->bindParam(2,$user);
				  $this->statement->execute();

				  $arrayOfFuel  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function selectKeroseneFuelLeftedInTheTankYestraday($yesrdayDate,$user){
			try {

				  $this->query  = "select * from remaaining where date=? and  user=?  and fuelName='Kerosene'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$yesrdayDate);
				  $this->statement->bindParam(2,$user);
				  $this->statement->execute();

				  $arrayOfFuel  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function selectAllFuelRemarkedByOuAndOther($yesrdayDate){
			try {

				  $this->query  = "select * from remaaining where date=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$yesrdayDate);
				  $this->statement->execute();

				  $arrayOfFuel  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		public function sisThereAnyPompistedOnTable($supervisorName){
			try {
				  $this->query  = "select * from users where SupervisedBy=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$supervisorName);
				  $this->statement->execute();
				  return  $this->statement->rowCount();


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}



		public function sisThereAnyPompistedOnTableReallyData($supervisorName){
			try {
				  $this->query  = "select * from users where SupervisedBy=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$supervisorName);
				  $this->statement->execute();

				  $arraOfSuper  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	 $arraOfSuper  = $data;
				  }
				  return $arraOfSuper;


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		public function tryToRegisterNewClientPompiste($pumpistFullName,$pumpistGender,$pumpistPhone,$pumpistUsername,$pumpistPassword,$pumpistBranch,$supervisorAccount){
			try {
				  $this->query  = "insert into users set userfullNames=?,userGender=?,userPhone=?,userName=?,userPassword=?,userAssignedBranch=?,SupervisedBy=?,userStatus='no_action',userRole='Pump Attendant'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$pumpistFullName);
				  $this->statement->bindParam(2,$pumpistGender);
				  $this->statement->bindParam(3,$pumpistPhone);
				  $this->statement->bindParam(4,$pumpistUsername);
				  $this->statement->bindParam(5,$pumpistPassword);
				  $this->statement->bindParam(6,$pumpistBranch);
				  $this->statement->bindParam(7,$supervisorAccount);

				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }



			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}	


		public function tryToRegisterNewSupervisor($superNames,$superGender,$superPhone,$superUsername,$superPassword,$superBranch,$superVisedAccount){
			try {
				  $this->query  = "insert into users set userfullNames=?,userGender=?,userPhone=?,userName=?,userPassword=?,userAssignedBranch=?,SupervisedBy=?,userStatus='no_action',userRole='Supervisor'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superNames);
				  $this->statement->bindParam(2,$superGender);
				  $this->statement->bindParam(3,$superPhone);
				  $this->statement->bindParam(4,$superUsername);
				  $this->statement->bindParam(5,$superPassword);
				  $this->statement->bindParam(6,$superBranch);
				  $this->statement->bindParam(7,$superVisedAccount);

				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function defaultSpStation($fuelName,$flUnitPrice,$flQuantity,$flRemaining,$superUsername,$appliedOn = ''){
			try {
				  $this->query  = "insert into fuelatsp set flName=?,flUnitPrice=?,flQuantity=?,flRemaining=?,flStatus='full_tanked',fldoneBy=?,appliedOn=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$fuelName);
				  $this->statement->bindParam(2,$flUnitPrice);
				  $this->statement->bindParam(3,$flQuantity);
				  $this->statement->bindParam(4,$flRemaining);
				  $this->statement->bindParam(5,$superUsername);
				  $this->statement->bindParam(6,$appliedOn);
				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function tryToModifyExistinSupervisor($superNames,$superGender,$superPhone,$superUsername,$superPassword,$superBranch,$superId){
			try {
				  $this->query  = "update  users set userfullNames=?,userGender=?,userPhone=?,userName=?,userPassword=?,userAssignedBranch=? where userId =?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superNames);
				  $this->statement->bindParam(2,$superGender);
				  $this->statement->bindParam(3,$superPhone);
				  $this->statement->bindParam(4,$superUsername);
				  $this->statement->bindParam(5,$superPassword);
				  $this->statement->bindParam(6,$superBranch);
				  $this->statement->bindParam(7,$superId);

				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		




		public function tryToModifyExistingPompiste($pumpistFullName,$pumpistGender,$pumpistPhone,$pumpistPassword,$pumpistUsername){
			try {
				  $this->query  = "update  users set userfullNames=?,userGender=?,userPhone=?,userPassword=? where userName=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$pumpistFullName);
				  $this->statement->bindParam(2,$pumpistGender);
				  $this->statement->bindParam(3,$pumpistPhone);
				  $this->statement->bindParam(4,$pumpistPassword);
				  $this->statement->bindParam(5,$pumpistUsername);
				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function deletePumpisteFromTheTable($pumpistUsername){
			try {
				  $this->query  = "delete from  users where userName=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$pumpistUsername);
				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }
				  $this->statement->execute();

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}

		public function selectFuelInTheTank($fuelInTankId){
			try {
				  $this->query  = "select * from fuelatsp where flId=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$fuelInTankId);
				  $this->statement->execute();

				  $arrayOfFuels  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuels  = $data;
				  }
				  return $arrayOfFuels;

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function setModifyExistingFuelInTheTank($onFuelId,$nowPrice,$nowFuel,$nowRem){
			try {

			  	  $this->query  = "update fuelatsp set flUnitPrice=?,flQuantity=?,flRemaining=? where flId=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$nowPrice);
				  $this->statement->bindParam(2,$nowFuel);
				  $this->statement->bindParam(3,$nowRem);
				  $this->statement->bindParam(4,$onFuelId);
				 
				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }


				 
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectToDaysRemarkedInformation($toDaysDate){
			try {

				  $this->query  = "select * from remaaining where date=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$toDaysDate);
				  $this->statement->execute();

				  $arrayOfFuel  = array();

				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;


			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectPumpisteCollector($superVisor){
			try {
				  $this->query  = "select distinct doneby  from clients where supervisorAccount=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function selectFuelHistory($superVisor){
			try {
				  $this->query  = "select distinct fuelConsumed  from clients where supervisorAccount=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectPaymentHistory($superVisor){
			try {
				  $this->query  = "select distinct paymentStatus  from clients where supervisorAccount=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectFilteredDataByPompisteName($pompistUsername,$superVisor){
			try {
				  $this->query  = "select *  from clients where doneby=? and  supervisorAccount=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$pompistUsername);
				  $this->statement->bindParam(2,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function selectFilteredDataBySelectedFuel($selectedFuel,$superVisor){
			try {
				  $this->query  = "select *  from clients where fuelConsumed=? and  supervisorAccount=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$selectedFuel);
				  $this->statement->bindParam(2,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectFilteredDataByPaymentStatus($selectedByPayment,$superVisor){
			try {
				  $this->query  = "select *  from clients where paymentStatus=? and  supervisorAccount=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$selectedByPayment);
				  $this->statement->bindParam(2,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectFilteredDataByDatePurchsed($purchasedOnDate,$superVisor){
			try {
				  $this->query  = "select *  from clients where date=? and  supervisorAccount=? ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$purchasedOnDate);
				  $this->statement->bindParam(2,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function selectFilteredRangeOfDate($fromDateOn,$ToDateOn,$superVisor){
			try {
				  $this->query  = "select *  from clients where date between  ? and ? and  supervisorAccount=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$fromDateOn);
				  $this->statement->bindParam(2,$ToDateOn);
				  $this->statement->bindParam(3,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectAllClientFromMyPompiste($superVisor){
			try {
				  $this->query  = "select *  from clients where supervisorAccount=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superVisor);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function getAllInfoForManager($managerUsername){
			try {
				  $this->query  = "select *  from spmanager where ManagerUsername=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$managerUsername);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function gatherAllInformationRelatedToSupervisor(){
			try {
				  $this->query  = "select *  from users where userRole='Supervisor'";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function selectInfoRelatedToSingleSuperVisor($superId){
			try {
				  $this->query  = "select *  from users where userId=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superId);
				  $this->statement->execute();
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		



		public function deleteSuperFromSyteme($superId) {
			try {
				  $this->query  = "delete from users where userId=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$superId);
				 
				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}		


		public function selectSupervisorToViewTheirRepport() {
			try {
				  $this->query  = "select distinct(supervisorAccount), spBranch  from clients";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->execute();
				  
				  $arrayOfFuel  = array();
				  while ($data  = $this->statement->fetchAll()) {
				  	$arrayOfFuel  = $data;
				  }
				  return $arrayOfFuel;

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}


		public function tryToSaveCardTapped($cardId){
			try {
				  $this->query  = "insert into cards set rfid=?,registered='0',claimed='0',date=?";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->bindParam(1,$cardId);
				  $now = date('Y-m-d H:i:s');
				  $this->statement->bindParam(2,$now);
				  if ($this->statement->execute()) {
				  	return true;
				  }else{
				  	return false;
				  }
			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}	


		public function fetchTappedCardData() {
			try {
				  $this->query  = "select cards.id as id, cards.rfid as rfid, clients.* from cards LEFT JOIN clients on cards.rfid = clients.rfid where cards.claimed = '0' order by cards.id desc ";
				  $this->statement  = $this->conn->prepare($this->query);
				  $this->statement->execute();
				  
				  $count = $this->statement->rowCount();

				  if($count == 0){
					return '';
				  }
				  else{
					$data  = $this->statement->fetchAll();
					$this->query  = "update cards set claimed = '1' where id=?";
					$this->statement  = $this->conn->prepare($this->query);
					$this->statement->bindParam(1,$data[0][0]);
					$this->statement->execute();

					$balance = $this->tryToAccessAllInformationRegardToTheTappedCard($data[0][1]);
					$data[0]['balance'] = $balance[0]['balance'];
					return $data[0]; 
				  }

			} catch (Exception $e) {
				echo $e->getMessage();
			}
		}




	}
?>