<?php
$sql = '';
$sqlParams = [$id];

if ($DBtable === 'business_consultant') {

    $sql = "SELECT * FROM business_consultant
            WHERE business_consultant_id = ? AND status = '1'";

} elseif ($DBtable === 'business_trainee') {

    $sql = "SELECT * FROM business_trainee
            WHERE business_trainee_id = ? AND status = '1'";

} elseif ($DBtable === 'corporate_agency') {

    $sql = "SELECT * FROM corporate_agency
            WHERE corporate_agency_id = ? AND status = '1'";

} elseif ($DBtable === 'ca_travelagency' || $DBtable === 'travel_consultant') {

    $sql = "SELECT * FROM ca_travelagency
            WHERE ca_travelagency_id = ? AND status = '1'";

} elseif ($DBtable === 'channel_business_director') {

    $sql = "SELECT * FROM channel_business_director
            WHERE channel_business_director_id = ? AND status = '1'";

} elseif ($DBtable === 'ca_customer' || $DBtable === 'customer') {

    $sql = "SELECT * FROM ca_customer
            WHERE ca_customer_id = ? AND status = '1'";

} elseif ($DBtable === 'business_chanel_manager') {

    $sql = "SELECT * FROM employees
            WHERE employee_id = ? AND status = '1' AND user_type = 24";

} elseif (
    $DBtable === 'business_developement_manager' ||
    $DBtable === 'business_development_manager'
) {

    $sql = "SELECT * FROM employees
            WHERE employee_id = ? AND status = '1' AND user_type = 25";

} elseif ($DBtable === 'relationship_manager') {

    $sql = "SELECT * FROM employees
            WHERE employee_id = ? AND status = '1' AND user_type = 31";

} elseif ($DBtable === 'employees') {

    $sql = "SELECT * FROM employees
            WHERE employee_id = ? AND status = '1'";

} elseif ($DBtable === 'business_mentor') {

    $sql = "SELECT * FROM business_mentor
            WHERE business_mentor_id = ? AND status = '1'";

} elseif ($DBtable === 'master_franchisee') {

    $sql = "SELECT * FROM master_franchisee
            WHERE master_franchisee_id = ? AND status = '1'";

} elseif ($DBtable === 'sponsor_franchisee') {

    $sql = "SELECT * FROM sponsor_franchisee
            WHERE sponsor_franchisee_id = ? AND status = '1'";

} elseif ($DBtable === 'sub_franchisee') {

    $sql = "SELECT * FROM sub_franchisee
            WHERE sub_franchisee_id = ? AND status = '1'";

} elseif ($DBtable === 'institution') {

    $sql = "SELECT * FROM institution
            WHERE institution_id = ? AND status = '1'";

} elseif ($DBtable === 'zonal_manager') {

    $sql = "SELECT * FROM zonal_manager
            WHERE zonal_manager_id = ? AND status = '1'";

} elseif ($DBtable === 'institution_branch_manager') {

    $sql = "SELECT * FROM institution_branch_manager
            WHERE institution_branch_manager_id = ? AND status = '1'";

} elseif ($DBtable === 'chief_techno_enterprise') {

    $sql = "SELECT * FROM chief_techno_enterprise
            WHERE chief_techno_enterprise_id = ? AND status = '1'";

} elseif ($DBtable === 'executive_techno_enterprise') {

    $sql = "SELECT * FROM executive_techno_enterprise
            WHERE executive_techno_enterprise_id = ? AND status = '1'";

} elseif ($DBtable === 'super_techno_enterprise') {

    $sql = "SELECT * FROM super_techno_enterprise
            WHERE super_techno_enterprise_id = ? AND status = '1'";

}

if ($sql === '') {
    die(
        'Invalid or unsupported profile type: ' .
        htmlspecialchars($DBtable, ENT_QUOTES, 'UTF-8')
    );
}

$stmt = $conn->prepare($sql);
$stmt->execute($sqlParams);

$stmt->setFetchMode(PDO::FETCH_ASSOC);
$reporting_manager_name = '';
$customer_type='';
if ($stmt->rowCount() > 0) {
    $statename='';
    $countryname='';
    $cityname='';
    $pincode='';
    $aadhar_card ='';
    foreach (($stmt->fetchAll()) as $key => $row) {
        if ($DBtable == 'business_developement_manager' || $DBtable == 'business_chanel_manager' || $DBtable == 'relationship_manager') {
            $bank_passbook='';
            $pan_card='';
            $fid = $row['id'];
            $name = $row['name'];
            $email = $row['email'];
            $country_code = $row['country_code'];
            $contact_no =$row['contact'];
            $reporting_manager_id = $row['reporting_manager'];
            $date_of_birth = $row['date_of_birth'];
            $date_of_joining = $row['date_of_joining'];
            $gender = $row['gender'];
            $department = $row['department'];
            $design = $row['designation'];
            $zone = $row['zone'];
            $branch = $row['branch'];
            $address = $row['address'];
            $profile_pic = $row['profile_pic'];
            $id_proof = $row['id_proof'];
            $bank_details = $row['bank_details'];
            $register_by = $row['register_by'];
            $user_type = $row['user_type'];
            // $register_date=$row['register_date'];
            $rd = new DateTime($row['register_date']);
            $rdate = $rd->format('d-m-Y');

            //get country
            $departments = $conn->prepare("SELECT dept_name FROM department where id='" . $department . "' and status='1' ");
            $departments->execute();
            $departments->setFetchMode(PDO::FETCH_ASSOC);
            if ($departments->rowCount() > 0) {
                $department = $departments->fetch();
                $departmentname = $department['dept_name'];
            }

            //get state
            $designations = $conn->prepare("SELECT designation_name FROM designation where id='" . $design . "' and status='1' ");
            $designations->execute();
            $designations->setFetchMode(PDO::FETCH_ASSOC);
            if ($designations->rowCount() > 0) {
                $desig = $designations->fetch();
                $employeeDesignationName = $desig['designation_name'];
            }
            //get city
            $zones = $conn->prepare("SELECT zone_name FROM zone where id='" . $zone . "' and status='1' ");
            $zones->execute();
            $zones->setFetchMode(PDO::FETCH_ASSOC);
            if ($zones->rowCount() > 0) {
                $zone = $zones->fetch();
                $zone_name = $zone['zone_name'];
            }

            //get city
            $branchs = $conn->prepare("SELECT branch_name FROM branch where id='" . $branch . "' and status='1' ");
            $branchs->execute();
            $branchs->setFetchMode(PDO::FETCH_ASSOC);
            if ($branchs->rowCount() > 0) {
                $branch = $branchs->fetch();
                $branch_name = $branch['branch_name'];
            }

            //get city
            $employees = $conn->prepare("SELECT name FROM employees where employee_id='" . $reporting_manager_id . "' and status='1' ");
            $employees->execute();
            $employees->setFetchMode(PDO::FETCH_ASSOC);
            if ($employees->rowCount() > 0) {
                $employee = $employees->fetch();
                $employee_name = $employee['name'];
            }

            // Get Reporting Manager Name

            if (is_null($reporting_manager_id)) {
                $reporting_manager_name = 'Not Applicable';
            } else {
                $reporting_managers = $conn->prepare("SELECT * FROM employees WHERE employee_id = :reporting_manager");
                $reporting_managers->execute(['reporting_manager' => $reporting_manager_id]);
                $reporting_managers->setFetchMode(PDO::FETCH_ASSOC);
                if ($reporting_managers->rowCount() > 0) {
                    $reporting_manager = $reporting_managers->fetch();
                    $reporting_manager_name = $reporting_manager['name'];
                }
            }
            
        } else {
            if ($DBtable == 'sub_franchisee' || $DBtable == 'institution') {
                $initial_inv = $row['amount'];
            }
            $customer_type= $DBtable == 'ca_customer'?$row['customer_type']:'';
            $rd = new DateTime($row['register_date']);
            $rdate = $rd->format('d-m-Y');
            $fid = $row['id'];
            $user_type = $row['user_type'];
            if($DBtable == 'zonal_manager'){
                $name = $row['name']; 
                $nominee_name = 'NA';
                $nominee_relation = 'NA';
                $reference_no = 'NA';
                $contact_no = $row['country_code'] . $row['contact'];
                $registrant = 'NA';
                $voting_card = 'NA';
                $date_of_joining = 'NA';
                $gender = 'NA';
                $department = 'NA';
                $design = 'NA';
                $zone = 'NA';
                $branch = 'NA';
                $zone_name ='NA';
                $branch_name ='NA';
                $employee_name ='NA';
                $departmentname ='NA';
                $id_proof='NA';
                $bank_details='NA';
            }else{
                if($user_type == 32){
                    $firstname = $row['name'];
                    $lastname = '';
                    $incorporation_date=$row['incorporation_date'];
                    $no_branches=$row['no_of_branches'];
                    $ins_type=$row['types_of_institution'];
                    $ins_phone=$row['country_code'].$row['contact_no'];
                    $ins_pan=$row['institution_pan'];
                    $ins_email=$row['email'];
                    $ins_address=$row['address'];
                    $ins_bank_and_branch_name=$row['bank_and_branch_name'];
                    $ins_incop=$row['certificate_of_incorporation'];
                    $ins_gstin=$row['gstin'];
                    $ins_pan_card=$row['pan_card'];
                    $ins_address_proof=$row['pan_card'];
                    $ins_board_resolution=$row['board_resolution'];
                    $ins_bank_passbook=$row['bank_passbook'];
                    $ins_payment_proof=$row['payment_proof'];
                }else{
                    $firstname = $row['firstname'];
                    $lastname = $row['lastname'];
                }
                if (in_array($user_type, ['34', '35', '36'])) {
                    $sql_doc = "SELECT nominee_name,nominee_relation
                            FROM nominee_details
                            WHERE user_id = :user_id
                            LIMIT 1";

                    $stmt_doc = $conn->prepare($sql_doc);
                    $stmt_doc->execute([
                        ':user_id' => $id
                    ]);

                    $rown = $stmt_doc->fetch(PDO::FETCH_ASSOC);
                    
                    $nominee_name = $rown['nominee_name'];
                    $nominee_relation = $rown['nominee_relation'];
                }else if($user_type != 32){
                    $nominee_name = $row['nominee_name'];
                    $nominee_relation = $row['nominee_relation'];
                }
                $reference_no = $row['reference_no']??'';
                $contact_no = $row['country_code'] . $row['contact_no'];
                $registrant = $row['registrant']??'';
                if (!in_array($user_type, ['34', '35', '36','32'])) {$voting_card = $row['voting_card'];}
            }
            $email = $row['email'];
            $date_of_birth = $user_type!=32?$row['date_of_birth']:'';
            $gender = $user_type!=32?$row['gender']:'';
            $country = $row['country'];
            $state = $row['state'];
            $city = $row['city'];
            $address = $row['address'];
            if (in_array($user_type, ['34', '35', '36'])) {

                $sql_doc = "SELECT profile_pic
                            FROM documents
                            WHERE user_id = :user_id
                            LIMIT 1";

                $stmt_doc = $conn->prepare($sql_doc);
                $stmt_doc->execute([
                    ':user_id' => $id
                ]);

                $rowp = $stmt_doc->fetch(PDO::FETCH_ASSOC);

                $profile_pic = $rowp['profile_pic'] ?? '';
            }else{
                $profile_pic = $user_type!=32?$row['profile_pic']:'';
            }
            if (in_array($user_type, ['34', '35', '36'])) {
                $sql_doc = "SELECT *
                        FROM documents
                        WHERE user_id = :user_id
                        LIMIT 1";

                $stmt_doc = $conn->prepare($sql_doc);
                $stmt_doc->execute([
                    ':user_id' => $id
                ]);

                $documents = $stmt_doc->fetch(PDO::FETCH_ASSOC);
            }else{
                $pan_card = $row['pan_card'];
            }
            if (!in_array($user_type, ['34', '35', '36','32'])) {$aadhar_card = $row['aadhar_card'];}
            
            // bank passbook field name changed in ca_travelagency table
            if ($DBtable == 'ca_travelagency' || $DBtable == 'ca_customer' || $DBtable == 'institution_branch_manager') {
                $bank_passbook = $row['passbook'];
            } else {
                if (!in_array($user_type, ['34', '35', '36'])) {$bank_passbook = $row['bank_passbook'];}
            }

            if ($DBtable == 'corporate_agency' || $DBtable == 'ca_travelagency' || $DBtable == 'ca_customer' || $DBtable == 'institution_branch_manager') {
                $payment_proof = $row['payment_proof'];
                $payment_mode = $row['payment_mode'];
                $cheque_no = $row['cheque_no'];
                $cheque_date = $row['cheque_date'];
                $bank_name = $row['bank_name'];
                $transaction_no = $row['transaction_no'];
            }
            if ($DBtable == 'ca_customer') {
                $ta_ref_no = $row['ta_reference_no'];
                $ta_name = $row['ta_reference_name'];
            }

            $pincode = $row['pincode'];
            //get country
            $countries = $conn->prepare("SELECT country_name FROM countries where id='" . $country . "' and status='1' ");
            $countries->execute();
            $countries->setFetchMode(PDO::FETCH_ASSOC);
            if ($countries->rowCount() > 0) {
                $country = $countries->fetch();
                $countryname = $country['country_name'];
            }

            //get state
            $states = $conn->prepare("SELECT state_name FROM states where id='" . $state . "' and status='1' ");
            $states->execute();
            $states->setFetchMode(PDO::FETCH_ASSOC);
            if ($states->rowCount() > 0) {
                $state = $states->fetch();
                $statename = $state['state_name'];
            }
            //get city
            $cities = $conn->prepare("SELECT city_name FROM cities where id='" . $city . "' and status='1' ");
            $cities->execute();
            $cities->setFetchMode(PDO::FETCH_ASSOC);
            if ($cities->rowCount() > 0) {
                $city = $cities->fetch();
                $cityname = $city['city_name'];
            }
        }
        //edit array
        if ($DBtable == 'business_mentor' || $DBtable == 'sponsor_franchisee' || $DBtable == 'master_franchisee') {
            $edit_arr = [
                            "id" => $id,
                            "reference_no" => $row['reference_no'],
                            "register_by" => $row['register_by'],
                            "country" => $row['country'],
                            "state" => $row['state'],
                            "city" => $row['city'],
                            "zone" => $row['zone'],
                            "branch" => $row['branch'],
                            "type" => "registered",
                            "user_type" => $row['user_type'],
                            "tr_check" => "1"
                        ];
        } else if ($DBtable == 'corporate_agency' || $DBtable == 'sub_franchisee') { // 16/29
            $edit_arr = [
                            "user_id" => $id,
                            "reference_no" => $row["reference_no"],
                            "register_by" => $row["register_by"],
                            "country" => $row["country"],
                            "state" => $row["state"],
                            "city" => $row["city"],
                            "type" => "registered",
                            "user_type" => $row["user_type"],
                            "tr_check" => "1"
                            
                        ];
        } else if ($DBtable == 'ca_travelagency' || $DBtable == 'institution_branch_manager') { // 11/33
            $edit_arr = [
                            "id" => $id,
                            "reference_no" => $row["reference_no"],
                            "register_by" => $row["register_by"],
                            "country" => $row["country"],
                            "state" => $row["state"],
                            "city" => $row["city"],
                            "type" => "registered",
                            "user_type" => $row["user_type"],
                            "tr_check" => "1"
                        ];
        } else if ($DBtable == 'ca_customer') { // 10
            $edit_arr = [
                            "id" => $id,
                            "reference_no" => $row["reference_no"],
                            "register_by" => $row["register_by"],
                            "country" => $row["country"],
                            "state" => $row["state"],
                            "city" => $row["city"],
                            "type" => "registered",
                            "user_type" => $row["user_type"],
                            "tr_check" => "1"
                        ];
        } else if ($DBtable == 'business_chanel_manager' || $DBtable == 'business_developement_manager' || $DBtable == 'relationship_manager') { // 25
            $edit_arr = [
                            "employee_id" => $id,
                            "reporting_manager" => $row["reporting_manager"],
                            "register_by" => $row["register_by"],
                            "department" => $row["department"],
                            "designation" => $row["designation"],
                            "zone" => $row["zone"],
                            "branch" => $row["branch"],
                            "type" => "registered",
                            "user_type" => $row["user_type"],
                            "tr_check" => "1"
                        ];
        } else if ($DBtable == 'zonal_manager') { // 27
            $edit_arr = [
                            "zonal_manager_id" => $id,
                            "reporting_manager" => "NA",
                            "register_by" => $row["register_by"],
                            "department" => "NA",
                            "designation" => "NA",
                            "zone" => $row["zone"],
                            "branch" => "NA",
                            "type" => "registered",
                            "user_type" => $row["user_type"],
                            "tr_check" => "1"
                        ];
        }
    }
}
$employeeTables = [
    'business_developement_manager',
    'business_development_manager',
    'business_chanel_manager',
    'relationship_manager',
    'employees',
    'zonal_manager'
];

if (in_array($DBtable, $employeeTables, true)) {
    $User_name = $name ?? '';
} else {
    $User_name = trim(($firstname ?? '') . ' ' . ($lastname ?? ''));
}