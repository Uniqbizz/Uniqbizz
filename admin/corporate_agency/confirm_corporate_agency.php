<?php
	require "../connect.php";
	include('../../e-mail/phpmailer_smtp/smtp/PHPMailerAutoload.php'); // phpmailer smtp 
	include('../assets/submit/mail_trap_cred.php'); //mailtrap cred

	date_default_timezone_set('Asia/Calcutta'); //set default timeZone
	$todayYear = date('Y'); // year for Custom Id genaration
	$register_Date = date('Y-m-d H:i:s'); //date added when user is confirmed 

	$id = $_POST["id"];
	$uname = $_POST["uname"];
	$utype = $_POST["usertype"]; //add to handle franchisee logic

	$string = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#%^*()";
	$password = substr(str_shuffle($string), 0, 8);
	$status = '1';
	$user_type_id = $utype == 'te' ? '16' : ($utype == 'sf' ? '29' : '');

	$register_by = '1';

	date_default_timezone_set('Asia/Calcutta');
	$todayYear = date('Y');

	$subY = substr($todayYear, 2, 4);
	if ($user_type_id == '16') { //Techno Enterprise / corporate agency 
		$sql9 = $conn->prepare("SELECT * from corporate_agency where id='" . $id . "' and status='2'");
		$sql9->execute();
		$sql9->setFetchMode(PDO::FETCH_ASSOC);
		if ($sql9->rowCount() > 0) {
			foreach (($sql9->fetchAll()) as $key9 => $row9) {

				$registerDate = new DateTime($row9['added_on']);
				$doj = $registerDate->format('d/m/Y');
				$name = $row9['firstname'] . ' ' . $row9['lastname'];
				$address = $row9['address'];
				$country_code = $row9['country_code'];
				$contact_no = $row9['contact_no'];
				$reference_no = $row9['reference_no'];
				$registrant = $row9['registrant'];
				$amount = $row9['amount'];
				$converted = $row9['converted'];
			}
		}
		//coverted lable logic
		$convertedMark = $converted == "1" ? "(Converted)":"";

		$reference_id = substr($reference_no, 0, 2);

		$bch_id = "";
		$bch_name = "";
		$bch_user_type_id = "";
		$bdm_id = "";
		$bdm_name = "";
		$bdm_user_type_id = "";
		$bdm_ref = "";
		$BM_id = "";
		$BM_name = "";
		$BM_ref = "";
		$CommiAmt = "";
		
		if ($reference_id == "BM") {

			$sql10 = $conn->prepare("SELECT * FROM business_mentor WHERE business_mentor_id = '" . $reference_no . "'");
			$sql10->execute();
			$sql10->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql10->rowCount() > 0) {
				foreach (($sql10->fetchAll()) as $key10 => $row10) {
					$BM_id = $row10['business_mentor_id'];
					$BM_name = $row10['firstname'] . ' ' . $row10['lastname'];
					$BM_ref = $row10['reference_no']??'';
				}
			}
			if ( $BM_ref !='Not Applicable') {
				$sql11 = $conn->prepare("SELECT * FROM employees WHERE employee_id = '" . $BM_ref . "'");
				$sql11->execute();
				$sql11->setFetchMode(PDO::FETCH_ASSOC);
				if ($sql11->rowCount() > 0) {
					foreach (($sql11->fetchAll()) as $key11 => $row11) {
						$bdm_id = $row11['employee_id'];
						$bdm_name = $row11['name'];
						$bdm_user_type_id = $row11['user_type'];
						$bdm_ref = $row11['reporting_manager'];
					}
				}
				if ($bdm_ref == 'null') {
					$sql12 = $conn->prepare("SELECT * FROM employees WHERE employee_id = '" . $bdm_ref . "'");
					$sql12->execute();
					$sql12->setFetchMode(PDO::FETCH_ASSOC);
					if ($sql12->rowCount() > 0) {
						foreach (($sql12->fetchAll()) as $key12 => $row12) {
							$bch_id = $row12['employee_id'];
							$bch_name = $row12['name'];
							$bch_user_type_id = $row12['user_type'];
						}
					}
				}
			}


			$bmCommiAmt = $convertedMark == "" ? $amount * 0.025 : 0; //12500
			$bdmCommiAmt = $convertedMark == "" ? $amount * 0.025 : 0; //12500

		} else if ($reference_id == "BH") {
			$sql10 = $conn->prepare("SELECT * FROM employees WHERE employee_id = '" . $reference_no . "' AND user_type = '25' AND status = '1' ");
			$sql10->execute();
			$sql10->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql10->rowCount() > 0) {
				foreach (($sql10->fetchAll()) as $key10 => $row10) {
					$bdm_id = $row10['employee_id'];
					$bdm_name = $row10['name'];
					$bdm_ref = $row10['reporting_manager'];
				}
			}

			$bdmCommiAmt = $convertedMark == "" ? $amount * 0.05 : 0; //25000
		} 
		
		if ($reference_id == "ST") {

			$sql10 = $conn->prepare("SELECT * FROM super_techno_enterprise WHERE super_techno_enterprise_id = '" . $reference_no . "'");
			$sql10->execute();
			$sql10->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql10->rowCount() > 0) {
				foreach (($sql10->fetchAll()) as $key10 => $row10) {
					$STE_id = $row10['super_techno_enterprise_id'];
					$STE_name = $row10['firstname'] . ' ' . $row10['lastname'];
					$STE_ref = $row10['reference_no']??'';
				}
			}
			if ($STE_ref) {
				$sql11 = $conn->prepare("SELECT * FROM executive_techno_enterprise WHERE executive_techno_enterprise_id = '" . $STE_ref . "'");
				$sql11->execute();
				$sql11->setFetchMode(PDO::FETCH_ASSOC);
				if ($sql11->rowCount() > 0) {
					foreach (($sql11->fetchAll()) as $key11 => $row11) {
						$ETE_id = $row11['executive_techno_enterprise_id'];
						$ETE_name = $row11['firstname'] . ' ' . $row11['lastname'];
						$ETE_ref = $row11['reference_no']??'';
						// $ETE_user_type_id = $row11['user_type'];
						// $ETE_ref = $row11['reporting_manager'];
					}
				}
			}
			if ($ETE_ref) {
				$sql12 = $conn->prepare("SELECT * FROM chief_techno_enterprise WHERE chief_techno_enterprise_id = '" . $ETE_ref . "'");
				$sql12->execute();
				$sql12->setFetchMode(PDO::FETCH_ASSOC);
				if ($sql12->rowCount() > 0) {
					foreach (($sql12->fetchAll()) as $key12 => $row12) {
						$CTE_id = $row12['chief_techno_enterprise_id'];
						$CTE_name = $row12['firstname'] . ' ' . $row12['lastname'];
						// $bdm_user_type_id = $row11['user_type'];
						// $bdm_ref = $row11['reporting_manager'];
					}
				}
			}


			$CTECommiAmt = $convertedMark == "" ? $amount * 0.0125 : 0; // 1.25%

			$ETECommiAmt = $convertedMark == "" ? $amount * 0.025 : 0; // 2.5%

			$STECommiAmt = $convertedMark == "" ? $amount * 0.05 : 0; // 5%

		}


		if ($amount == "200000") {
			$business_package = "standard";
		} else if ($amount == "300000") {
			$business_package = "prime";
		} else if ($amount == "500000") {
			$business_package = "premium";
		}

		$sql2 = $conn->prepare("SELECT distinct corporate_agency_id,SUBSTRING(corporate_agency_id,3,6) as tc_id from corporate_agency where status='1' OR status='3' order by tc_id DESC limit 1");
		$sql2->execute();
		$sql2->setFetchMode(PDO::FETCH_ASSOC);
		if ($sql2->rowCount() > 0) {
			foreach (($sql2->fetchAll()) as $key3 => $row3) {
				$corporate_agency_id = $row3["corporate_agency_id"];
			}
			if ($corporate_agency_id == '') {
				$uid = 'TE' . $subY . '0111';
			} else {

				$subV = substr($corporate_agency_id, 2, 4);
				if ($subV == $subY) {
					$corporate_agency_id++;
					$corporate_agency_id = str_pad($corporate_agency_id, 4, '0', STR_PAD_LEFT);
					$uid = $corporate_agency_id;
				} else {

					$corporate_agency_id++;
					$fid = substr($corporate_agency_id, 4);
					$newValue = 'TE' . $subY . $fid;
					$Ncorporate_agency_id = str_pad($newValue, 4, '0', STR_PAD_LEFT);
					$uid = $Ncorporate_agency_id;
				}
			}
		} else {
			$uid = 'TE' . $subY . '0111';
		}

		//log file
		$title = "Techno Enterprise";
		$message = $uid . " has been approved";
		$message2 = $uid . " has been approved";
		$fromWhom = "1";
		$operation = "Confirm";

		$sql1 = "UPDATE corporate_agency SET status=:status,corporate_agency_id=:corporate_agency_id, register_date=:register_date WHERE id=:id";
		$stmt = $conn->prepare($sql1);
		$result =  $stmt->execute(array(
			':status' => $status,
			':corporate_agency_id' => $uid,
			':register_date' => $register_Date,
			':id' => $id
		));
		//get state id
		$sqlState = "SELECT state FROM corporate_agency WHERE id = :id";
		$stmtState = $conn->prepare($sqlState);
		$stmtState->execute([':id' => $id]);

		$state = $stmtState->fetch(PDO::FETCH_ASSOC);

		// To get just the state value
		$stateValue = $state['state'];

		if ($reference_id == "BM") {
			$sql13 = "INSERT INTO `ca_hierarchy` (bch_id, bdm_id, bm_id, ca_id ) VALUES (:bch_id ,:bdm_id, :bm_id, :ca_id)";
			$stmt3 = $conn->prepare($sql13);
			$result2 = $stmt3->execute(array(
				':bch_id' => $bch_id,
				':bdm_id' => $bdm_id,
				':bm_id' => $BM_id,
				':ca_id' => $uid
			));
		}

		if ($result) {

			$sql = "INSERT INTO login (username,password, user_id, user_type_id , status) VALUES (:uname ,:password, :user_id, :user_type_id, :status)";
			$stmt3 = $conn->prepare($sql);

			$result2 = $stmt3->execute(array(
				':uname' => $uname,
				':password' => $password,
				':user_id' => $uid,
				':user_type_id' => $user_type_id,
				':status' => $status
			));

			if ($result2) {
				$sql4 = "INSERT INTO logs (user_id,title,message,message2,reference_no, register_by, from_whom,operation) VALUES (:user_id,:title ,:message, :message2, :reference_no, :register_by, :from_whom, :operation)";
				$stmt4 = $conn->prepare($sql4);

				$result3 = $stmt4->execute(array(
					':user_id' => $uid,
					':title' => $title,
					':message' => $message,
					':message2' => $message2,
					':reference_no' => $reference_no,
					':register_by' => $register_by,
					':from_whom' => $fromWhom,
					':operation' => $operation
				));
				// if TE is converted flag set to '1' (Amount reinvested from old to new module) then no commission is given to upper heiracy user, but statements are required.
				if ($result3) {
					if ($reference_id == "BC" || ($reference_id == "BH" && $stateValue != 6)) {
						if ($reference_id == "BC") {
							
							$message = "BC - " . $Bc_name . " " . $Bc_id . " earned " . ($convertedMark == ""? "0" : $bcCommiAmt) . "/- on recruting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " . ";

							$insertCALSql = "INSERT INTO ca_payout (business_mentor, message, business_package, business_package_amount, comm_amt, corporate_agency, status) VALUES (:business_mentor, :message, :business_package, :business_package_amount, :comm_amt, :corporate_agency, :status) ";
							$insertCAL = $conn->prepare($insertCALSql);
							$result4 = $insertCAL->execute(array(
								':business_mentor' => $id,
								':message' => $message,
								':business_package' => $business_package,
								':business_package_amount' => $amount,
								':comm_amt' => $bcCommiAmt??'0',
								':corporate_agency' => $uid,
								':status' => '2'
							));
						}

						//BDM state!=6
						if ($reference_id == "BH" && $stateValue != 6) {
							
							$message = "BDM - " . $bdm_name . " " . $bdm_id . " earned " . $bdmCommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". ";

							$insertCALSql = "INSERT INTO ca_payout (business_mentor, message, business_package, business_package_amount, comm_amt, corporate_agency, status) VALUES (:business_mentor, :message, :business_package, :business_package_amount, :comm_amt, :corporate_agency, :status) ";
							$insertCAL = $conn->prepare($insertCALSql);
							$result4 = $insertCAL->execute(array(
								':business_mentor' => $id,
								':message' => $message,
								':business_package' => $business_package,
								':business_package_amount' => $amount,
								':comm_amt' => $bdmCommiAmt,
								':corporate_agency' => $uid,
								':status' => '2'
							));
						}
					} else if ($reference_id == "BH" && $stateValue == 6) { // isolation for Goa state only

						$message = "BDM - " . $bdm_name . " " . $bdm_id . " earned " . $bdmCommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark." . ";

						$insertCALSql = "INSERT INTO `goa_bdm_payout` (bdm_id, message, business_package, business_package_amount, comm_amt, techno_enterprise, status) VALUES (:bdm_id, :message, :business_package, :business_package_amount, :comm_amt, :techno_enterprise, :status) ";
						$insertCAL = $conn->prepare($insertCALSql);
						$result4 = $insertCAL->execute(array(
							':bdm_id' => $id,
							':message' => $message,
							':business_package' => $business_package,
							':business_package_amount' => $amount,
							':comm_amt' => $bdmCommiAmt,
							':techno_enterprise' => $uid,
							':status' => '2'
						));
					} else if ($reference_id == "BM" && $stateValue == 6) { // isolation for Goa state only

						$message = "BM - " . $BM_name . " " . $BM_id . " earned " . $bmCommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". ";

						$insertCALSql = "INSERT INTO `goa_bm_payout` 
						(bm_id, message, business_package, business_package_amount, comm_amt, techno_enterprise, status) 
						VALUES (:bm_id, :message, :business_package, :business_package_amount, :comm_amt, :techno_enterprise, :status) ";
						$insertCAL = $conn->prepare($insertCALSql);
						$result4 = $insertCAL->execute(array(
							':bm_id' => $BM_id,
							':message' => $message,
							':business_package' => $business_package,
							':business_package_amount' => $amount,
							':comm_amt' => $bmCommiAmt,
							':techno_enterprise' => $uid,
							':status' => '2'
						));

						// $message = "BDM - " . $bdm_name . " " . $bdm_id . " earned " . $bdmCommiAmt . "/-  on recruiting Techno Enterprise through BM - " . $BM_name . " " . $BM_id . " . Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " $convertedMark. ";

						// $insertCALSql = "INSERT INTO `goa_bdm_payout` (bdm_id, message, business_package, business_package_amount, comm_amt, techno_enterprise, status) VALUES (:bdm_id, :message, :business_package, :business_package_amount, :comm_amt, :techno_enterprise, :status) ";
						// $insertCAL = $conn->prepare($insertCALSql);
						// $result4 = $insertCAL->execute(array(
						// 	':bdm_id' => $bdm_id,
						// 	':message' => $message,
						// 	':business_package' => $business_package,
						// 	':business_package_amount' => $amount,
						// 	':comm_amt' => $bdmCommiAmt,
						// 	':techno_enterprise' => $uid,
						// 	':status' => '2'
						// ));
					} else if ($reference_id == "BM") { // slab logic no long required
						// $message = "BM - " . $BM_name . " " . $BM_id . " earned " . $bmCommiAmt . "/- on recruting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " . ";
						// $id = $BM_id;
						// $CommiAmt = $bmCommiAmt;
						//added bm bdm and bcm slab logic by sv on 17-02-2025
						$current_month = date('m');
						$current_year = date('Y');

						// Get all CA data for the current month
						$stmt = $conn->prepare("SELECT * FROM corporate_agency WHERE MONTH(register_date) = ? AND YEAR(register_date) = ? AND status = '1'");
						$stmt->execute([$current_month, $current_year]);
						$ca_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

						$bm_id_amt = [];
						$bdm_id_amt = [];

						// Step 1: Calculate BM Earnings for each TE 
						foreach ($ca_data as $row) {
							$bm_id = $row['reference_no'];
							$ca_id = $row['corporate_agency_id'];
							$ca_name = $row['firstname'] . " " . $row['lastname'];
							$te_register_date = $row['register_date'];

							$stmt_bm_date = $conn->prepare("SELECT * FROM business_mentor WHERE business_mentor_id = ?");
							$stmt_bm_date->execute([$bm_id]);
							$bm_data = $stmt_bm_date->fetch(PDO::FETCH_ASSOC);

							if (!$bm_data) continue;
							$bm_register_date = $bm_data['register_date'];
							$bm_name = $bm_data['firstname'] . " " . $bm_data['lastname'];

							if ($te_register_date <= $bm_register_date) continue;

							// Messages
							
							$message_bm = "BM - " . $bm_name . "(ID:" . $bm_id . ") earned".($convertedMark == ""? "0" : "Rs.12,500")." /- on recruiting Techno Enterprise. Techno Enterprise Name - " . $ca_name . "(ID:" . $ca_id . ") $convertedMark";
							$message_ca = "Recruited Techno Enterprise - " . $ca_name . "(ID:" . $ca_id . ") under BM " . $bm_name ." ".($convertedMark == ""? "" : $convertedMark);
							// Check if BM payout already exists for the current month
							$stmt_check = $conn->prepare("SELECT id FROM bm_payout_history WHERE bm_user_id = ? AND ca_user_id = ? AND MONTH(payout_date) = ? AND YEAR(payout_date) = ?");
							$stmt_check->execute([$bm_id, $ca_id, $current_month, $current_year]);

							if ($stmt_check->rowCount() == 0) {
								// Insert BM Payout 
								if($converted == "1"){
									$stmt_insert = $conn->prepare("INSERT INTO bm_payout_history (bm_user_id, message_bm, ca_user_id, message_ca, payout_amount, payout_date) VALUES (?, ?, ?, ?, 0, NOW())");
								}else if($converted == "2"){
									$stmt_insert = $conn->prepare("INSERT INTO bm_payout_history (bm_user_id, message_bm, ca_user_id, message_ca, payout_amount, payout_date) VALUES (?, ?, ?, ?, 25000, NOW())");
								}
								$stmt_insert->execute([$bm_id, $message_bm, $ca_id, $message_ca]);
							}

							//$bm_id_amt[$bm_id] = ($bm_id_amt[$bm_id] ?? 0) + 25000;//not in use

							$result4 = 1;
						}

						// // Step 2: Calculate BDM Incentives
						// $stmt_bm = $conn->prepare("SELECT * FROM business_mentor WHERE status = '1'");
						// $stmt_bm->execute();
						// $bm_data = $stmt_bm->fetchAll(PDO::FETCH_ASSOC);

						// $bdm_bm_mapping = [];
						// foreach ($bm_data as $row) {
						// 	$bm_id = $row['business_mentor_id'];
						// 	$bdm_id = $row['reference_no'];

						// 	if (isset($bm_id_amt[$bm_id])) {
						// 		$bdm_bm_mapping[$bdm_id][] = $bm_id;
						// 	}
						// }

						// foreach ($bdm_bm_mapping as $bdm_id => $bms) {
						// 	$stmt_bdm_date = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
						// 	$stmt_bdm_date->execute([$bdm_id]);
						// 	$bdm_data = $stmt_bdm_date->fetch(PDO::FETCH_ASSOC);

						// 	if (!$bdm_data) continue;
						// 	$bdm_register_date = $bdm_data['register_date'];

						// 	$bm_total_amt = 0;
						// 	foreach ($bms as $bm) {
						// 		$bm_total_amt += $bm_id_amt[$bm] ?? 0;
						// 	}

						// 	$bm_count = count($bms);
						// 	$percentage = ($bm_count >= 5) ? 40 : (($bm_count >= 3) ? 30 : 20);
						// 	$bdm_incentive = ($bm_total_amt * $percentage) / 100;

						// 	$all_bms = json_encode($bms);
						// 	$message_bdm = "BDM - " . $bdm_data['name'] . " (ID:" . $bdm_id . ") earned Rs. " . $bdm_incentive . "/- on total commission of all Business Mentors, which is " . $percentage . "% of total commission Rs." . $bm_total_amt . "/-";
						// 	$message_bm = "All Business Mentors: " . implode(',', $bms) . ", total commission Rs." . $bm_total_amt . "/-";

						// 	// Check if BDM payout exists
						// 	$stmt_check = $conn->prepare("SELECT id FROM bdm_payout_history WHERE bdm_user_id = ? AND MONTH(payout_date) = ? AND YEAR(payout_date) = ?");
						// 	$stmt_check->execute([$bdm_id, $current_month, $current_year]);

						// 	if ($stmt_check->rowCount() == 0) {
						// 		// Insert new BDM payout
						// 		$stmt_insert = $conn->prepare("INSERT INTO bdm_payout_history (bdm_user_id, message_bdm, bm_user_id, message_bm, payout_amount, payout_date) VALUES (?, ?, ?, ?, ?, NOW())");
						// 		$stmt_insert->execute([$bdm_id, $message_bdm, $all_bms, $message_bm, $bdm_incentive]);
						// 	} else {
						// 		// Update existing BDM payout
						// 		$stmt_update = $conn->prepare("UPDATE bdm_payout_history SET payout_amount = ?, message_bdm = ?, message_bm = ?, bm_user_id = ? WHERE bdm_user_id = ? AND MONTH(payout_date) = ? AND YEAR(payout_date) = ?");
						// 		$stmt_update->execute([$bdm_incentive, $message_bdm, $message_bm, $all_bms, $bdm_id, $current_month, $current_year]);
						// 	}

						// 	$bdm_id_amt[$bdm_id] = $bdm_incentive;
						// }

						// // Step 3: Calculate BCM Incentives
						// $stmt_bdm = $conn->prepare("SELECT * FROM employees WHERE status = '1' AND user_type = '25'");
						// $stmt_bdm->execute();
						// $bdm_data = $stmt_bdm->fetchAll(PDO::FETCH_ASSOC);

						// $bcm_bdm_mapping = [];
						// foreach ($bdm_data as $row) {
						// 	$bcm_id = $row['reporting_manager'];
						// 	$bdm_id = $row['employee_id'];
						// 	if (isset($bdm_id_amt[$bdm_id])) {
						// 		$bcm_bdm_mapping[$bcm_id][] = $bdm_id;
						// 	}
						// }

						// foreach ($bcm_bdm_mapping as $bcm_id => $bdms) {
						// 	$stmt_bcm_date = $conn->prepare("SELECT register_date, name FROM employees WHERE employee_id = ?");
						// 	$stmt_bcm_date->execute([$bcm_id]);
						// 	$bcm_data = $stmt_bcm_date->fetch(PDO::FETCH_ASSOC);

						// 	$bdm_total_amt = array_sum(array_map(fn($bdm) => $bdm_id_amt[$bdm] ?? 0, $bdms));
						// 	$bdm_count = count($bdms);
						// 	$percentage = ($bdm_count >= 4) ? 40 : (($bdm_count == 3) ? 30 : 20);
						// 	$bcm_incentive = ($bdm_total_amt * $percentage) / 100;

						// 	$all_bdms = json_encode($bdms);
						// 	$message_bcm = "BCM - " . $bcm_data['name'] . " (ID:" . $bcm_id . ") earned Rs." . $bcm_incentive . "/- on total commission of Business Development Managers, which is " . $percentage . "% of total commission Rs." . $bdm_total_amt . "/-";
						// 	$message_bdm = "All Business Development Managers: " . implode(',', $bdms) . ", total commission Rs." . $bdm_total_amt . "/-";

						// 	// $stmt_update = $conn->prepare("INSERT INTO bcm_payout_history (bcm_user_id, message_bcm, bdm_user_id, message_bdm, payout_amount, payout_date) VALUES (?, ?, ?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE payout_amount = VALUES(payout_amount), message_bcm = VALUES(message_bcm), message_bdm = VALUES(message_bdm)");
						// 	// $stmt_update->execute([$bcm_id, $message_bcm, $all_bdms, $message_bdm, $bcm_incentive]);

						// 	// Check if BCM payout exists for the current month and year
						// 	$stmt_check = $conn->prepare("SELECT id FROM bcm_payout_history WHERE bcm_user_id = ? AND MONTH(payout_date) = ? AND YEAR(payout_date) = ?");
						// 	$stmt_check->execute([$bcm_id, $current_month, $current_year]);

						// 	if ($stmt_check->rowCount() == 0) {
						// 		// Insert new BCM payout
						// 		$stmt_insert = $conn->prepare("
						// 		INSERT INTO bcm_payout_history (bcm_user_id, message_bcm, bdm_user_id, message_bdm, payout_amount, payout_date) 
						// 		VALUES (?, ?, ?, ?, ?, NOW())");
						// 		$stmt_insert->execute([$bcm_id, $message_bcm, $all_bdms, $message_bdm, $bcm_incentive]);
						// 	} else {
						// 		// Update existing BCM payout for the current month & year
						// 		$stmt_update = $conn->prepare("
						// 		UPDATE bcm_payout_history 
						// 		SET payout_amount = ?, message_bcm = ?, message_bdm = ?, bdm_user_id = ?
						// 		WHERE bcm_user_id = ? AND MONTH(payout_date) = ? AND YEAR(payout_date) = ?");
						// 		$stmt_update->execute([$bcm_incentive, $message_bcm, $message_bdm, $all_bdms, $bcm_id, $current_month, $current_year]);
						// 	}
						// }

						//end of slab log
					} else if($reference_id == "ST"){ //new TE payout table to handle for STE->ETE->CTE
						$STE_message="STE - " . $STE_name . " " . $STE_id . " earned " . $STECommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". ";
						$ETE_message="ETE - " . $ETE_name . " " . $ETE_id . " earned " . $ETECommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". With Reference of Super Techno Enterprise ".$STE_name." ".$STE_id.".";
						$CTE_message="CTE - " . $CTE_name . " " . $CTE_id . " earned " . $CTECommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". With Reference of Executive Techno Enterprise ".$ETE_name." ".$ETE_id.".";
						$TE_message="Techno Enterprise - "  .$name." ".$uid. " has join with reference of STE " .$STE_name." ".$STE_id.". Recruitment Fee - Rs.".$amount."/-";
						$sqlTEPayout=$conn->prepare("
										INSERT INTO techno_enterprise_payout (cte_id, cte_message, cte_amount, cte_status, ete_id, 
													ete_message, ete_amount, ete_status, ste_id, ste_message, ste_amount, ste_status, 
													te_id, te_message, te_amount) 
										VALUES (:cte_id, :cte_message, :cte_amount, :cte_status, :ete_id, 
													:ete_message, :ete_amount, :ete_status, :ste_id, :ste_message, :ste_amount, :ste_status, 
													:te_id, :te_message, :te_amount)
										");
						$result4 = $sqlTEPayout->execute([
							":cte_id"			=>	$CTE_id,
							":cte_message"		=>	$CTE_message,
							":cte_amount" 		=>	$CTECommiAmt,
							":cte_status" 		=>	2,
							":ete_id" 			=>	$ETE_id,
							":ete_message" 		=>	$ETE_message,
							":ete_amount" 		=>	$ETECommiAmt,
							":ete_status" 		=>	2,
							":ste_id" 			=>	$STE_id,
							":ste_message" 		=>	$STE_message,
							":ste_amount" 		=>	$STECommiAmt,
							":ste_status" 		=>	2,
							":te_id" 			=>	$uid,
							":te_message" 		=>	$TE_message,
							":te_amount"		=>	$amount
						]);
					} else if (strpos($reference_no, 'MF') === 0) {

						$master_franchisee = $reference_no;

						$stmt = $conn->prepare("
							SELECT reference_no, firstname, lastname
							FROM master_franchisee
							WHERE master_franchisee_id = :ref
						");
						$stmt->execute([':ref' => $master_franchisee]);
						$row = $stmt->fetch(PDO::FETCH_ASSOC);

						if ($row) {

							$mf_name = $row['firstname'] . ' ' . $row['lastname'];

							if ($converted == "1") {
								$STECommiAmt = 0;
								$convertedMark = "(Converted)";
							} else {
								$STECommiAmt = $amount * 0.05;
								$convertedMark = "";
							}

							// Keep MF title in message
							$STE_message = "Master Franchisee (MF) $mf_name ($master_franchisee) earned Rs $STECommiAmt/- on registering Techno Enterprise Lite. Techno Enterprise Lite Name - $name (ID:$uid). Techno Enterprise Lite Amount: Rs $amount/- $convertedMark";

							$TE_message = "$name ($uid) was onboarded via Master Franchisee (MF) $mf_name ($master_franchisee) as a Techno Enterprise Lite and paid Rs $amount/- $convertedMark";

							// Store MF payout in STE columns
							$sqlTEPayout = $conn->prepare("
								INSERT INTO techno_enterprise_payout
								(
									ste_id,
									ste_message,
									ste_amount,
									ste_status,
									te_id,
									te_message,
									te_amount
								)
								VALUES
								(
									:ste_id,
									:ste_message,
									:ste_amount,
									:ste_status,
									:te_id,
									:te_message,
									:te_amount
								)
							");

							$result4 = $sqlTEPayout->execute([
								':ste_id'      => $master_franchisee,
								':ste_message' => $STE_message,
								':ste_amount'  => $STECommiAmt,
								':ste_status'  => 2,
								':te_id'       => $uid,
								':te_message'  => $TE_message,
								':te_amount'   => $amount
							]);

							// Referring employee
							if (
								!empty($row['reference_no']) &&
								$row['reference_no'] != 'Not Applicable' &&
								$row['reference_no'] != 'NA'
							) {

								$ref_manager = $row['reference_no'];

								$stmt2 = $conn->prepare("
									SELECT name, user_type
									FROM employees
									WHERE employee_id = :employee_id
								");
								$stmt2->execute([':employee_id' => $ref_manager]);
								$ref = $stmt2->fetch(PDO::FETCH_ASSOC);

								if ($ref) {

									$refCommiAmt = ($converted == "1") ? 0 : $amount * 0.025;

									$ref_name = $ref['name'];

									$ref_designation =
										$ref['user_type'] == '24' ? 'BCM' :
										($ref['user_type'] == '25' ? 'BDM' :
										($ref['user_type'] == '31' ? 'RM' : 'Unknown'));

									$message_ref = "$ref_designation - $ref_name ($ref_manager) earned Rs $refCommiAmt/- on registering Techno Enterprise Lite. Techno Enterprise Lite Name - $name (ID:$uid) via Master Franchisee (MF) $mf_name ($master_franchisee) $convertedMark";
								}
							}
						}
					}elseif (strpos($reference_no, 'SF') === 0) {

						$master_franchisee = $reference_no;

						$stmt = $conn->prepare("
							SELECT firstname, lastname, reference_no
							FROM sponsor_franchisee
							WHERE sponsor_franchisee_id = :sf_id
						");
						$stmt->execute([':sf_id' => $master_franchisee]);
						$sf = $stmt->fetch(PDO::FETCH_ASSOC);

						if ($sf) {

							$sf_name = $sf['firstname'] . ' ' . $sf['lastname'];

							if ($converted == "1") {
								$STECommiAmt = 0;
								$convertedMark = "(Converted)";
							} else {
								$STECommiAmt = $amount * 0.05;
								$convertedMark = "";
							}

							// Keep SF title in message
							$STE_message = "Sponsor Franchisee (SF) $sf_name ($master_franchisee) earned Rs $STECommiAmt/- on registering Techno Enterprise Lite. Techno Enterprise Lite Name - $name (ID:$uid). Techno Enterprise Lite Amount: Rs $amount/- $convertedMark";

							$TE_message = "$name ($uid) was onboarded via Sponsor Franchisee (SF) $sf_name ($master_franchisee) as a Techno Enterprise Lite and paid Rs $amount/- $convertedMark";

							// Store SF payout in STE columns
							$sqlTEPayout = $conn->prepare("
								INSERT INTO techno_enterprise_payout
								(
									ste_id,
									ste_message,
									ste_amount,
									ste_status,
									te_id,
									te_message,
									te_amount
								)
								VALUES
								(
									:ste_id,
									:ste_message,
									:ste_amount,
									:ste_status,
									:te_id,
									:te_message,
									:te_amount
								)
							");

							$result4 = $sqlTEPayout->execute([
								':ste_id'      => $master_franchisee,
								':ste_message' => $STE_message,
								':ste_amount'  => $STECommiAmt,
								':ste_status'  => 2,
								':te_id'       => $uid,
								':te_message'  => $TE_message,
								':te_amount'   => $amount
							]);

							// Referring employee
							if (
								!empty($sf['reference_no']) &&
								$sf['reference_no'] != 'Not Applicable' &&
								$sf['reference_no'] != 'NA'
							) {

								$ref_manager = $sf['reference_no'];

								$stmt2 = $conn->prepare("
									SELECT name, user_type
									FROM employees
									WHERE employee_id = :employee_id
								");
								$stmt2->execute([':employee_id' => $ref_manager]);
								$ref = $stmt2->fetch(PDO::FETCH_ASSOC);

								if ($ref) {

									$refCommiAmt = ($converted == "1") ? 0 : $amount * 0.025;

									$ref_name = $ref['name'];

									$ref_designation =
										$ref['user_type'] == '24' ? 'BCM' :
										($ref['user_type'] == '25' ? 'BDM' :
										($ref['user_type'] == '31' ? 'RM' : 'Unknown'));

									$message_ref = "$ref_designation - $ref_name ($ref_manager) earned Rs $refCommiAmt/- on registering Techno Enterprise Lite. Techno Enterprise Lite Name - $name (ID:$uid) via Sponsor Franchisee (SF) $sf_name ($master_franchisee) $convertedMark";
								}
							}
						}
					}

					if ($result4) {
						// cbd not active user 
						if ($reference_id == "BC") {
							$message_cbd = "CBD - " . $cbd_name . " " . $cbd_id . " earned " . $cbdCommiAmt . "/- When BC - " . $Bc_name . " " . $Bc_id . " recruited Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ".";
							$payout_type = "Contracting Payout";

							$insertCBDPaySQL = " INSERT INTO cbd_payout (cbd_id cbd_name, payout_type, user_id, user_name, message, amount, status) VALUES (:cbd_id, :cbd_name, :payout_type, :user_id, :user_name, :message, :amount, :status) ";
							$insertCBDPay = $conn->prepare($insertCBDPaySQL);
							$result5 = $insertCBDPay->execute(array(
								':cbd_id' => $cbd_id,
								':cbd_name' => $cbd_name,
								':payout_type' => $payout_type,
								':user_id' => $Bc_id,
								':user_name' => $Bc_name,
								':message' => $message_cbd,
								':amount' => $cbdCommiAmt,
								':status' => '2'
							));
						} else {
							$result5 = 1;
						}

						if ($result5) {
							//sms
							$apikey = "O1y4qz6QvEirxbrmPubk0g";
							$apisender = "UNIQBI";
							// 	  $msg ="Welcome to Bizzmirth holidays. Your ID is '".$uname."' and your password is '".$password."'";
							$msg = "Welcome to the Uniqbizz. 

							Visit uniqbizz.com
															
							Your ID is : - 
															
							Email ID: - '" . $uname . "'
															
							Password: - '" . $password . "'
															
							Thank You";
							$num = $country_code . $contact_no; // MULTIPLE NUMBER VARIABLE PUT HERE...!
							$ms = rawurlencode($msg); //This for encode your message content
							$url = 'https://www.smsgatewayhub.com/api/mt/SendSMS?APIKey=' . $apikey . '&senderid=' . $apisender . '&channel=1&DCS=0&flashsms=0&number=' . $num . '&text=' . $ms . '&route=1';
							//echo $url;
							$ch = curl_init($url);
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
							curl_setopt($ch, CURLOPT_POST, 1);
							curl_setopt($ch, CURLOPT_POSTFIELDS, "");
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, 2);
							$data = curl_exec($ch);
							echo '

							';

							//email
							$fromEmail = 'support@uniqbizz.com';
							$to = $uname; //$uname contains email of user which is now registering 
							$subject = 'Login Credentials - Bizzmirth Holidays Pvt ltd';
							$userTypeName = 'Techno Enterprise ';
						
							// html design for registration email 
							include('../assets/submit/registration_email.php');
							
							// php mailer structure
							include('../assets/submit/php_mailer_structure.php');

						} else {
							echo 0;
						}
					} else {
						echo 0;
					}
				} else {
					echo 0;
				}
			} else {
				echo 0;
			}
		} else {
			echo 0;
		}
	} else if ($user_type_id == '29') { //franchisee
		$sql9 = $conn->prepare("SELECT * from sub_franchisee where id='" . $id . "' and status='2'");
		$sql9->execute();
		$sql9->setFetchMode(PDO::FETCH_ASSOC);
		if ($sql9->rowCount() > 0) {
			foreach (($sql9->fetchAll()) as $key9 => $row9) {

				$registerDate = new DateTime($row9['added_on']);
				$doj = $registerDate->format('d/m/Y');
				$name = $row9['firstname'] . ' ' . $row9['lastname'];
				$address = $row9['address'];
				$country_code = $row9['country_code'];
				$contact_no = $row9['contact_no'];
				$reference_no = $row9['reference_no'];
				$registrant = $row9['registrant'];
				$amount = $row9['amount'];
				$state = $row9['state'];
				$converted = $row9['converted'];
			}
		}

		//coverted lable logic
		$convertedMark = $converted == "1" ? "(Converted)":"";

		//reference
		$reference_id = substr($reference_no, 0, 2);
		//added on 15-10-2025 by SV
		$bdm_id='';
		$bdm_name='';
		$bdm_user_type='25';
		$CTE_id='NA';
		
		//--------------------------
		//Master Franchisee edidted on 15-10-2025 by SV
		if ($reference_id == 'MF') {
			//master franchisee
			$sql10 = $conn->prepare("SELECT * FROM master_franchisee WHERE master_franchisee_id = '" . $reference_no . "'");
			$sql10->execute();
			$sql10->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql10->rowCount() > 0) {
				foreach (($sql10->fetchAll()) as $key10 => $row10) {
					$Sf_id = $row10['master_franchisee_id'];
					$Sf_name = $row10['firstname'] . ' ' . $row10['lastname'];
					$bdm_id = $row10['reference_no'];
					$bdm_name = $row10['registrant'];
					// $Sf_ref = $row10['reference_no']; No ref for MF since ZM removed 26-07-2025
				}
			}
			//zonal manager removed from system, 26-07-2025
			// $sql11 = $conn->prepare("SELECT * FROM zonal_manager WHERE zonal_manager_id = '" . $Sf_ref . "'");
			// $sql11->execute();
			// $sql11->setFetchMode(PDO::FETCH_ASSOC);
			// if ($sql11->rowCount() > 0) {
			// 	foreach (($sql11->fetchAll()) as $key11 => $row11) {
			// 		$Mf_id = $row11['zonal_manager_id'];
			// 		$Mf_name = $row11['name'];
			// 	}
			// }
		}
		//----------------------------------------------
		//sponsor Franchisee edited on 15-10-2025 by SV
		if ($reference_id == 'SF') {

			$sql11 = $conn->prepare("SELECT * FROM sponsor_franchisee WHERE sponsor_franchisee_id = '" . $reference_no . "'");
			$sql11->execute();
			$sql11->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql11->rowCount() > 0) {
				foreach (($sql11->fetchAll()) as $key11 => $row11) {
					$Sf_id = $row11['sponsor_franchisee_id'];
					$Sf_name = $row11['firstname'] .' '. $row11['lastname'] ;
					$bdm_id = $row11['reference_no'];
					$bdm_name = $row11['registrant'];
				}
			}
		}
		//---------------------------------------------------
		//Business Mentor edited on 11-04-2026 by PN
		if ($reference_id == 'BM') {

			$sql11 = $conn->prepare("SELECT * FROM business_mentor WHERE business_mentor_id = '" . $reference_no . "'");
			$sql11->execute();
			$sql11->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql11->rowCount() > 0) {
				foreach (($sql11->fetchAll()) as $key11 => $row11) {
					$Sf_id = $row11['business_mentor_id'];
					$Sf_name = $row11['firstname'] .' '. $row11['lastname'] ;
					$bdm_id = $row11['reference_no'];
					$bdm_name = $row11['registrant'];
				}
			}
		}
		//---------------------------------------------------
		//BDM/BCM/RM added on 15-10-2025 by SV
		if ($reference_id == 'BH') {

			$sql11 = $conn->prepare("SELECT * FROM employees WHERE employee_id = '" . $reference_no . "'");
			$sql11->execute();
			$sql11->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql11->rowCount() > 0) {
				foreach (($sql11->fetchAll()) as $key11 => $row11) {
					$bdm_id = $row11['employee_id'];
					$bdm_name = $row11['name'];
					$bdm_user_type = $row11['user_type']; //25/24/31 ->BDM/BCM/RM
				}
			}
		}

		// Franchisee Added through STE reference
		if ($reference_id == "ST") {

			$sql10 = $conn->prepare("SELECT * FROM super_techno_enterprise WHERE super_techno_enterprise_id = '" . $reference_no . "'");
			$sql10->execute();
			$sql10->setFetchMode(PDO::FETCH_ASSOC);
			if ($sql10->rowCount() > 0) {
				foreach (($sql10->fetchAll()) as $key10 => $row10) {
					$STE_id = $row10['super_techno_enterprise_id'];
					$STE_name = $row10['firstname'] . ' ' . $row10['lastname'];
					$STE_ref = $row10['reference_no']??'';
				}
			}
			if ($STE_ref) {
				$sql11 = $conn->prepare("SELECT * FROM executive_techno_enterprise WHERE executive_techno_enterprise_id = '" . $STE_ref . "'");
				$sql11->execute();
				$sql11->setFetchMode(PDO::FETCH_ASSOC);
				if ($sql11->rowCount() > 0) {
					foreach (($sql11->fetchAll()) as $key11 => $row11) {
						$ETE_id = $row11['executive_techno_enterprise_id'];
						$ETE_name = $row11['firstname'] . ' ' . $row11['lastname'];
						$ETE_ref = $row11['reference_no']??'';
						// $ETE_user_type_id = $row11['user_type'];
						// $ETE_ref = $row11['reporting_manager'];
					}
				}
			}
			if ($ETE_ref) {
				$sql12 = $conn->prepare("SELECT * FROM chief_techno_enterprise WHERE chief_techno_enterprise_id = '" . $ETE_ref . "'");
				$sql12->execute();
				$sql12->setFetchMode(PDO::FETCH_ASSOC);
				if ($sql12->rowCount() > 0) {
					foreach (($sql12->fetchAll()) as $key12 => $row12) {
						$CTE_id = $row12['chief_techno_enterprise_id'];
						$CTE_name = $row12['firstname'] . ' ' . $row12['lastname'];
						// $bdm_user_type_id = $row11['user_type'];
						// $bdm_ref = $row11['reporting_manager'];
					}
				}
			}


			$CTECommiAmt = $convertedMark == "" ? $amount * 0.0125 : 0; // 1.25%

			$ETECommiAmt = $convertedMark == "" ? $amount * 0.025 : 0; // 2.5%

			$STECommiAmt = $convertedMark == "" ? $amount * 0.05 : 0; // 5%

		}

		//-----------------------------------------
		if ($amount == "500000") {
			$business_package = "premium";
		}
		// Fetch the highest numeric part from all sub_franchisee_id, ignoring prefix
		$sql2 = $conn->prepare("
			SELECT sub_franchisee_id,
				CAST(RIGHT(sub_franchisee_id, 5) AS UNSIGNED) AS numeric_part
			FROM sub_franchisee
			WHERE status = '1' OR status = '3'
			ORDER BY numeric_part DESC
			LIMIT 1
		");
		$sql2->execute();
		$sql2->setFetchMode(PDO::FETCH_ASSOC);

		// Get short name from states
		$sql3 = $conn->prepare("SELECT short_name FROM `states` WHERE id = :state_id");
		$sql3->bindParam(':state_id', $state, PDO::PARAM_INT);
		$sql3->execute();
		$sql3->setFetchMode(PDO::FETCH_ASSOC);

		$shortName = '';
		if ($row = $sql3->fetch()) {
			$shortName = $row['short_name']; // e.g., MP, GA, KA
		}

		// Year suffix (last 2 digits of year)
		$subY = date('y'); // e.g., 25 for 2025

		// Generate the next numeric part
		if ($row2 = $sql2->fetch()) {
			$lastNumber = (int)$row2['numeric_part']; // e.g., 3
			$nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT); // 00004
		} else {
			$nextNumber = '00001';
		}

		// Final UID for sub franchisee
		$uid = 'F' . $shortName . $subY . $nextNumber;

		// log for Franchisee
		$title = "Franchisee";
		$message = $uid . " has been approved";
		$message2 = $uid . " has been approved";
		$fromWhom = "1";
		$operation = "Confirm";

		$sql1 = "UPDATE sub_franchisee SET status=:status,sub_franchisee_id=:sub_franchisee_id, register_date=:register_date WHERE id=:id";
		$stmt = $conn->prepare($sql1);
		$result =  $stmt->execute(array(
			':status' => $status,
			':sub_franchisee_id' => $uid,
			':register_date' => $register_Date,
			':id' => $id
		));

		if ($result) {

			$sql = "INSERT INTO login (username,password, user_id, user_type_id , status) VALUES (:uname ,:password, :user_id, :user_type_id, :status)";
			$stmt3 = $conn->prepare($sql);

			$result2 = $stmt3->execute(array(
				':uname' => $uname,
				':password' => $password,
				':user_id' => $uid,
				':user_type_id' => $user_type_id,
				':status' => $status
			));

			if ($result2) {
				$sql4 = "INSERT INTO logs (user_id,title,message,message2,reference_no, register_by, from_whom,operation) VALUES (:user_id,:title ,:message, :message2, :reference_no, :register_by, :from_whom, :operation)";
				$stmt4 = $conn->prepare($sql4);

				$result3 = $stmt4->execute(array(
					':user_id' => $uid,
					':title' => $title,
					':message' => $message,
					':message2' => $message2,
					':reference_no' => $reference_no,
					':register_by' => $register_by,
					':from_whom' => $fromWhom,
					':operation' => $operation
				));
				//payouts
				// Determine who referred and calculate commissions

				$ref_manager = $bdm_id == 'Not Applicable'?'NA':$bdm_id;
				$message_ref = 'Not Applicable';
				$refCommiAmt = '0';
				$master_franchisee = '';
				$message_mf = '';
				$mfCommiAmt = '0';

				// Master Franchisee Referral edidted on 15-10-2025 by SV
				// if F is converted :flag set to '1', (Amount reinvested from old to new module) then no commission is given to upper heiracy user, but statements are required.
				if (strpos($reference_no, 'MF') === 0) {
					$master_franchisee = $reference_no;

					// Fetch MF ref and name
					$stmt = $conn->prepare("SELECT reference_no, firstname, lastname FROM master_franchisee WHERE master_franchisee_id = :ref");
					$stmt->execute([':ref' => $reference_no]);
					$row = $stmt->fetch(PDO::FETCH_ASSOC);

					if ($row) {
						$mf_name = $row['firstname'] . ' ' . $row['lastname'];
						if($converted == "1"){
							$mfCommiAmt = "0";
							$convertedMark = "(Converted)";
						}else if($converted == "2"){
							$mfCommiAmt = $amount * 0.05;
							$convertedMark = "";
						}
						$message_mf = "Master Franchisee(MF) $mf_name ($master_franchisee) earned Rs $mfCommiAmt/- on registering Franchisee.Franchisee Name - $name (ID:$uid). Franchisee Amount: Rs $amount /- $convertedMark";
						$message_sf="$name ($uid) was on-boarded via $mf_name ($master_franchisee) as a Franchisee and paid Rs $amount /- $convertedMark";
						// Getting ref of MF 
						if (!empty($row['reference_no']) && ($row['reference_no']) !== 'Not Applicable' && ($row['reference_no']) !== 'NA') {
							$ref_manager = $row['reference_no'];

							// Get ref name
							$stmt2 = $conn->prepare("SELECT name,user_type FROM employees WHERE employee_id = :employee_id");
							$stmt2->execute([':employee_id' => $ref_manager]);
							$ref = $stmt2->fetch(PDO::FETCH_ASSOC);
							if($converted == "1"){
								$refCommiAmt = "0";
							}else if($converted == "2"){
								$refCommiAmt = $amount * 0.025; //12500
							}
							$ref_name = $ref ? $ref['name'] : '';
							$ref_designation=$ref['user_type'] == '24'?'BCM':($ref['user_type'] == '25'?'BDM':($ref['user_type'] == '31'?'RM':'unknonwn'));
							$message_ref = "$ref_designation-$ref_name ($ref_manager) earned Rs $refCommiAmt/- on registering Franchisee.Franchisee Name - $name (ID:$uid) via $mf_name ($master_franchisee) $convertedMark";
						}
					}
				}
				// BM Referral edited on 11-04-2026 by PN
				elseif (strpos($reference_no, 'BM') === 0) {
					$master_franchisee = $reference_no;

					// Get SF name
					$stmt = $conn->prepare("SELECT firstname, lastname,reference_no FROM business_mentor WHERE business_mentor_id = :sf_id");
					$stmt->execute([':sf_id' => $master_franchisee]);
					$sf = $stmt->fetch(PDO::FETCH_ASSOC);
					$mfCommiAmt = $amount * 0.05; //25000
					$sf_name = $sf ? $sf['firstname'].' '.$sf['lastname'] : '';
					$message_mf = "Business Mentor(BM) $sf_name ($master_franchisee) earned Rs $mfCommiAmt/- on registering Franchisee.Franchisee Name - $name (ID:$uid). Franchisee Amount: Rs $amount /-";
					$message_sf="$name ($uid) was on-boarded via $sf_name ($master_franchisee) as a Franchisee and paid Rs $amount /-";
					if (!empty($sf['reference_no']) && $sf['reference_no'] !== 'Not Applicable' && $sf['reference_no'] !== 'NA') {
						$ref_manager = $sf['reference_no'];

						// Get ref name
						$stmt2 = $conn->prepare("SELECT name,user_type FROM employees WHERE employee_id = :employee_id");
						$stmt2->execute([':employee_id' => $ref_manager]);
						$ref = $stmt2->fetch(PDO::FETCH_ASSOC);
						$refCommiAmt = $amount * 0.025; //12500
						$ref_name = $ref ? $ref['name'] : '';
						$ref_designation=$ref['user_type'] == '24'?'BCM':($ref['user_type'] == '25'?'BDM':($ref['user_type'] == '31'?'RM':'unknonwn'));
						$message_ref = "$ref_designation-$ref_name ($ref_manager) earned Rs $refCommiAmt/- on registering Franchisee.Franchisee Name - $name (ID:$uid) via $sf_name ($master_franchisee)";
					}
				}
				//-------------------------------------------------------
				// Direct ZM Referral
				// elseif (strpos($reference_no, 'ZM') === 0) {
				// 	$zonal_manager = $reference_no;

				// 	// Get ZM name
				// 	$stmt = $conn->prepare("SELECT name FROM zonal_manager WHERE zonal_manager_id = :zm_id");
				// 	$stmt->execute([':zm_id' => $zonal_manager]);
				// 	$zm = $stmt->fetch(PDO::FETCH_ASSOC);
				// 	$zm_name = $zm ? $zm['name'] : '';
				// 	$message_zm = "Direct ZM commission (5%) for referring  $name . '(' . $uid . ') by $zm_name ($zonal_manager)";
				// 	$zmCommiAmt = $amount * 0.05; //25000
				// 	$message_mf = '';
				// 	$mfCommiAmt = 0;
				// 	$message_sf=$name . '(' . $uid . ') was on-boarded via '. $zm_name .'('.$zonal_manager.') as a Franchisee and paid Rs.' . $amount . '/-';
				// }

				// SF Referral edited on 15-10-2025 by SV
				elseif (strpos($reference_no, 'SF') === 0) {
					$master_franchisee = $reference_no;

					// Get SF name
					$stmt = $conn->prepare("SELECT firstname, lastname,reference_no FROM sponsor_franchisee WHERE sponsor_franchisee_id = :sf_id");
					$stmt->execute([':sf_id' => $master_franchisee]);
					$sf = $stmt->fetch(PDO::FETCH_ASSOC);
					if($converted == "1"){
						$mfCommiAmt = "0"; 
						$convertedMark = "(Converted)";
					}else if($converted == "2"){
						$mfCommiAmt = $amount * 0.05; //25000
						$convertedMark = "";
					}
					$sf_name = $sf ? $sf['firstname'].' '.$sf['lastname'] : '';
					$message_mf = "Sponsor Franchisee(SF) $sf_name ($master_franchisee) earned Rs $mfCommiAmt/- on registering Franchisee.Franchisee Name - $name (ID:$uid). Franchisee Amount: Rs $amount /- $convertedMark";
					$message_sf="$name ($uid) was on-boarded via $sf_name ($master_franchisee) as a Franchisee and paid Rs $amount /- $convertedMark";
					// Getting ref SF Sponser Franchisee
					if (!empty($sf['reference_no']) && $sf['reference_no'] !== 'Not Applicable' && $sf['reference_no'] !== 'NA') {
						$ref_manager = $sf['reference_no'];

						// Get ref name
						$stmt2 = $conn->prepare("SELECT name,user_type FROM employees WHERE employee_id = :employee_id");
						$stmt2->execute([':employee_id' => $ref_manager]);
						$ref = $stmt2->fetch(PDO::FETCH_ASSOC);
						if($converted == "1"){
							$refCommiAmt = "0"; 
						}else if($converted == "2"){
							$refCommiAmt = $amount * 0.025; //12500
						}
						$ref_name = $ref ? $ref['name'] : '';
						$ref_designation=$ref['user_type'] == '24'?'BCM':($ref['user_type'] == '25'?'BDM':($ref['user_type'] == '31'?'RM':'unknonwn'));
						$message_ref = "$ref_designation-$ref_name ($ref_manager) earned Rs $refCommiAmt/- on registering Franchisee.Franchisee Name - $name (ID:$uid) via $sf_name ($master_franchisee) $convertedMark";
					}
				}
				//----------------------------------------
				// Direct BDM/BCM/RM Referral add on 15-10-2025 by SV
				elseif (strpos($reference_no, 'BH') === 0) {
					$ref_manager = $reference_no;

					// Get BDM/BCM/RM name
					$stmt = $conn->prepare("SELECT name,user_type FROM employees WHERE employee_id = :ref_id");
					$stmt->execute([':ref_id' => $ref_manager]);
					$ref = $stmt->fetch(PDO::FETCH_ASSOC);
					if($converted == "1"){
						$refCommiAmt = "0";
						$convertedMark = "(Converted)";
					}else if($converted == "2"){
						$refCommiAmt = $amount * 0.05; //25000
						$convertedMark = "";
					}
					$ref_name = $ref ? $ref['name'] : '';
					$ref_designation=$ref['user_type'] == '24'?'BCM':($ref['user_type'] == '25'?'BDM':($ref['user_type'] == '31'?'RM':'unknonwn'));
					$message_ref = "Direct $ref_designation-$ref_name ($ref_manager) earned Rs $refCommiAmt/- on on registering Franchisee. Franchisee Name - $name (ID:$uid). Franchisee Amount: Rs $amount /- $convertedMark";
					$message_mf = '';
					$mfCommiAmt = 0;
					$message_sf="$name ($uid) was on-boarded via $ref_name ($ref_manager) as a Franchisee and paid Rs $amount /-"; // check veriable name
				}
				//CTE->ETE->STE->F
				else if($reference_id == "ST"){
						$master_franchisee=$STE_id;
						$message_mf=$STE_message="STE - " . $STE_name . " " . $STE_id . " earned " . $STECommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". ";
						$mfCommiAmt=$STECommiAmt;
						$ref_manager=$ETE_id;
						$message_ref=$ETE_message="ETE - " . $ETE_name . " " . $ETE_id . " earned " . $ETECommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". With Reference of Super Techno Enterprise ".$STE_name." ".$STE_id.".";
						$refCommiAmt=$ETECommiAmt;
						$CTE_message="CTE - " . $CTE_name . " " . $CTE_id . " earned " . $CTECommiAmt . "/- on recruiting Techno Enterprise. Name of the Techno Enterprise - " . $name . " " . $uid . ". Recruitment Fee - " . $amount . " ".$convertedMark.". With Reference of Executive Techno Enterprise ".$ETE_name." ".$ETE_id.".";
						$message_sf="Franchisee - "  .$name." ".$uid. " has join with reference of STE " .$STE_name." ".$STE_id.". Recruitment Fee - Rs.".$amount."/-"; // check veriable name
						
				}
				//------------------------------------
				//----------------------------------------------------
				// Insert into payout table
				$sql = "INSERT INTO `sub_franchisee_payout` (
							cte_id,message_cte,commission_cte,
							`zonal_manager`, `message_zm`, `commission_zm`, `status_zm`,
							`master_franchisee`, `message_mf`, `commission_mf`, `status_mf`,
							`sub_franchisee`, `message_sf`, `sf_amt_paid`, `status_sf`, `status`
						) VALUES (
							:cte_id,:message_cte,:commission_cte,
							:zonal_manager, :message_zm, :commission_zm, '2',
							:master_franchisee, :message_mf, :commission_mf, '2',
							:sub_franchisee, :message_sf, :sf_amt_paid, '2', '2'
						)";

				$stmt = $conn->prepare($sql);
				$inserted = $stmt->execute([
					':cte_id'				=>	$CTE_id ?? 'NA',
					':message_cte'			=>	$CTE_message ?? 'NA',
					':commission_cte'		=>	$CTECommiAmt ?? 'NA',
					':zonal_manager'     	=> 	$ref_manager ?? 'NA',
					':message_zm'        	=> 	$message_ref ?? 'NA',
					':commission_zm'      	=> 	$refCommiAmt,
					':master_franchisee' 	=> 	$master_franchisee,
					':message_mf'        	=> 	$message_mf,
					':commission_mf'      	=> 	$mfCommiAmt,
					':sub_franchisee'    	=> 	$uid,
					':message_sf'        	=> 	$message_sf,
					':sf_amt_paid'       	=> 	$amount
				]);


				$result5 = 1;
				if ($result5) {
					//sms
					$apikey = "O1y4qz6QvEirxbrmPubk0g";
					$apisender = "UNIQBI";
					// 	  $msg ="Welcome to Bizzmirth holidays. Your ID is '".$uname."' and your password is '".$password."'";
					$msg = "Welcome to the Uniqbizz. 

							Visit uniqbizz.com
															
							Your ID is : - 
															
							Email ID: - '" . $uname . "'
															
							Password: - '" . $password . "'
															
							Thank You";
					$num = $country_code . $contact_no; // MULTIPLE NUMBER VARIABLE PUT HERE...!
					$ms = rawurlencode($msg); //This for encode your message content
					$url = 'https://www.smsgatewayhub.com/api/mt/SendSMS?APIKey=' . $apikey . '&senderid=' . $apisender . '&channel=1&DCS=0&flashsms=0&number=' . $num . '&text=' . $ms . '&route=1';
					//echo $url;
					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($ch, CURLOPT_POST, 1);
					curl_setopt($ch, CURLOPT_POSTFIELDS, "");
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, 2);
					$data = curl_exec($ch);
					echo '

							';

					//email
					$fromEmail = 'support@uniqbizz.com';
					$to = $uname; //$uname contains email of user which is now registering 
					$subject = 'Login Credentials - Bizzmirth Holidays Pvt ltd';
					$userTypeName = 'Franchisee';
                   
					// html design for registration email 
                    include('../assets/submit/registration_email.php');
					
					// php mailer structure
                    include('../assets/submit/php_mailer_structure.php');

				} else {
					echo 0;
				}
			} else {
				echo 0;
			}
		} else {
			echo 0;
		}
	}
?>