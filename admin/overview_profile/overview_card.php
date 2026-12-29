<div class="card rounded-4">
    <div class="card-body">
        <?php if ($DBtable == 'business_developement_manager' || $DBtable == 'business_chanel_manager' || $DBtable == 'zonal_manager'|| $DBtable == 'relationship_manager') { ?>
            <form>
                <div class="row" id="formParent">
                    <!-- Personal Details -->
                    <div class="col-sm-6">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Full Name: <span class="ms-2"><?php echo $name; ?></span></label>
                            <!-- <input class="form-control" type="text" id="fullName" value="<?php echo $name; ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Date of Birth: <span class="ms-2"><?php echo $date_of_birth; ?></span></label>
                            <!-- <input class="form-control" type="date" id="birth_date" value="<?php echo $date_of_birth; ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-sm-6 " style="display: flex; justify-content: space-between; ">
                        <div class="input-block mb-3 col-sm-9">
                            <label class="col-form-label">Contact Number: <span class="ms-2"><?='+' . $contact_no ?></span></label>
                        </div>

                    </div>
                    <div class="col-sm-6">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Email: <span class="ms-2"><?php echo $email; ?></span></label>
                            
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Address: <span class="ms-2"><?php echo $address; ?></span></label>
                            
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="col-form-label">Gender:
                                <span class="ms-2">
                                    <?php
                                    if (strtolower($gender) == "male") {
                                        echo 'Male';
                                    } else if (strtolower($gender) == "female") {
                                        echo 'Female';
                                    } else if (strtolower($gender) == "other") {
                                        echo 'Other';
                                    }
                                    ?>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div id="employee" class="row <?= in_array($DBtable, ['business_developement_manager', 'business_chanel_manager','relationship_manager']) ? '' : 'd-none' ?>">
                        <!-- Employment Details -->
                        <h4 class="my-2">Employment Details</h4>
                        <div class="col-sm-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Joining Date: <span class="ms-2"><?php echo $date_of_joining; ?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Department: <span class="ms-2"><?= $departmentname ?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Designation: <span class="ms-2"><?= $designation ?></span></label>
                                
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Zone: <span class="ms-2"><?= $zone_name ?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Branch: <span class="ms-2"><?= $branch_name ?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Reporting Manager: <span class="ms-2"><?= $reporting_manager_name ?></span></label>
                            
                            </div>
                        </div>

                        <!-- Attachments -->
                        <h4 class="mt-2 mb-0">Attachments</h4>
                        <div class="col-sm-6">
                            <div class="input-block mt-1">
                                <label class="col-form-label">
                                    Profile Picture 
                                    <a href="<?php echo '../../uploading/' . $profile_pic; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path1" value="<?php echo $profile_pic; ?>">
                            <div id="preview1">
                                <div id="image_preview1">
                                    <?php
                                    if ($profile_pic == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre1" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $profile_pic . '" alt="Preview" id="img_pre1" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-1">
                                <label class="col-form-label">
                                    ID Proof (Aadhaar/PAN/Passport)
                                    <a href="<?php echo '../../uploading/' . $id_proof; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path2" value="<?php echo $id_proof; ?>">
                            <div id="preview2">
                                <div id="image_preview2">
                                    <?php
                                    if ($id_proof == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre2" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $id_proof . '" alt="Preview" id="img_pre2" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-3">
                                <label class="col-form-label">
                                    Bank Details for Salary Transfer
                                    <a href="<?php echo '../../uploading/' . $bank_details; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path3" value="<?php echo $bank_details; ?>">
                            <div id="preview3">
                                <div id="image_preview3">
                                    <?php
                                    if ($bank_details == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre3" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $bank_details . '" alt="Preview" id="img_pre3" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="zonal_manager" class="row <?=$DBtable == 'zonal_manager'?'':'d-none'?>">
                        <!-- Zonal Manager Details -->
                        <h4 class="my-2">Zonal Manager Details</h4>
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="input-block mb-3">
                                    <label for="country">Country: <span class="ms-2"><?php echo $countryname; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="country" placeholder="Enter country" value="<?php //echo $countryname; 
                                                                                                                                    ?>" readonly> -->
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-block mb-3">
                                    <label for="mystate">State: <span class="ms-2"><?=$statename ?></span></label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="input-block mb-3">
                                    <label for="city">City: <span class="ms-2"><?php echo $cityname; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="city" placeholder="Enter city" value="<?php //echo $cityname; 
                                                                                                                            ?>" readonly> -->
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-block mb-3">
                                    <label for="pin">Pincode: <span class="ms-2"><?php echo $pincode; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="pin" placeholder="Pincode" value="<?php //echo $pincode; 
                                                                                                                        ?>" readonly> -->
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <div class="input-block mb-3">
                                    <label for="address">Address: <span class="ms-2"><?php echo $address; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="address" placeholder="Enter First Name" value="<?php //echo $address; 
                                                                                                                                    ?>" readonly> -->
                                </div>
                            </div>
                        </div>

                        <!-- Attachments -->
                        <h4 class="mt-2 mb-0">Attachments</h4>
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-0">
                                <label for="file1">
                                    <b>PROFILE</b>
                                    <a href="<?php echo '../../uploading/' . $profile_pic; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label><br />
                            </div>
                            <div id="preview1">
                                <div id="image_preview1">
                                    <?php
                                    if ($profile_pic == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre1">';
                                    } else {
                                        echo '<img src="../../uploading/' . $profile_pic . '" alt="Preview" id="img_pre1">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 ">
                            <div class="mb-0">
                                <label for="file2">
                                    <b>AADHAR CARD</b>
                                    <a href="<?php echo '../../uploading/' . $aadhar_card; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label><br />
                            </div>
                            <div id="preview2">
                                <div id="image_preview2">
                                    <?php
                                    if ($aadhar_card == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre2">';
                                    } else {
                                        echo '<img src="../../uploading/' . $aadhar_card . '" alt="Preview" id="img_pre2">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-0">
                                <label for="file3">
                                    <b>PAN CARD</b>
                                    <a href="<?php echo '../../uploading/' . $pan_card; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label><br />
                            </div>
                            <div id="preview3">
                                <div id="image_preview3">
                                    <?php
                                    if ($pan_card == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre3">';
                                    } else {
                                        echo '<img src="../../uploading/' . $pan_card . '" alt="Preview" id="img_pre3">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-0">
                                <label for="file4">
                                    <b>BANK PASSBOOK</b>
                                    <a href="<?php echo '../../uploading/' . $bank_passbook; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label><br />
                            </div>
                            <div id="preview4">
                                <div id="image_preview4">
                                    <?php
                                    if ($bank_passbook == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre4">';
                                    } else {
                                        echo '<img src="../../uploading/' . $bank_passbook . '" alt="Preview" id="img_pre4">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                                                                                
                    </div>
                </div>
            </form>
        <?php } else if ($DBtable == 'institution') {  ?>
            <form>
                <div class="row">
                    <!-- Personal Details -->
                    <div class="col-sm-6">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Full Name: <span class="ms-2"><?php echo $firstname; ?></span></label>
                            <!-- <input class="form-control" type="text" id="fullName" value="<?php echo $name; ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Incorporation Date: <span class="ms-2"><?php echo $incorporation_date; ?></span></label>
                            <!-- <input class="form-control" type="date" id="birth_date" value="<?php echo $date_of_birth; ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-sm-6 " style="display: flex; justify-content: space-between; ">
                        <div class="input-block mb-3 col-sm-9">
                            <label class="col-form-label">Contact Number: <span class="ms-2"><?='+'. $ins_phone ?></span></label>
                        </div>

                    </div>
                    <div class="col-sm-6">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Email: <span class="ms-2"><?php echo $ins_email; ?></span></label>
                            
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="col-form-label">Type of Institution:
                                <span class="ms-2">
                                    <?= ucfirst(strtolower($ins_type)); ?>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- <div class="row"> -->
                        <!-- Employment Details -->
                        <!-- <h4 class="my-2">Registered Office Address</h4> -->
                        <div class="col-sm-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Contry: <span class="ms-2"><?php echo $countryname; ?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">State: <span class="ms-2"><?= $statename?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">City: <span class="ms-2"><?= $cityname ?></span></label>
                                
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Pincode: <span class="ms-2"><?= $pincode ?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Branch and Bank Name: <span class="ms-2"><?= $ins_bank_and_branch_name?></span></label>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Address: <span class="ms-2"><?php echo $ins_address; ?></span></label>
                            
                            </div>
                        </div>

                        <!-- Attachments -->
                        <h4 class="mt-2 mb-0">Attachments</h4>
                        <div class="col-sm-6">
                            <div class="input-block mt-1">
                                <label class="col-form-label">
                                    Certificate of Incorporation
                                    <a href="<?php echo '../../uploading/' . $ins_incop; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path1" value="<?php echo $ins_incop; ?>">
                            <div id="preview1">
                                <div id="image_preview1">
                                    <?php
                                    if ($ins_incop == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre1" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $ins_incop . '" alt="Preview" id="img_pre1" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-1">
                                <label class="col-form-label">
                                    GSTIN
                                    <a href="<?php echo '../../uploading/' . $ins_gstin; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path2" value="<?php echo $ins_gstin; ?>">
                            <div id="preview2">
                                <div id="image_preview2">
                                    <?php
                                    if ($ins_gstin == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre2" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $ins_gstin . '" alt="Preview" id="img_pre2" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-3">
                                <label class="col-form-label">
                                    Board Resolution
                                    <a href="<?php echo '../../uploading/' . $ins_board_resolution; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path3" value="<?php echo $ins_board_resolution; ?>">
                            <div id="preview3">
                                <div id="image_preview3">
                                    <?php
                                    if ($ins_board_resolution == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre3" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $ins_board_resolution . '" alt="Preview" id="img_pre3" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-1">
                                <label class="col-form-label">
                                    Bank Passbook
                                    <a href="<?php echo '../../uploading/' . $ins_bank_passbook; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path1" value="<?php echo $ins_bank_passbook; ?>">
                            <div id="preview1">
                                <div id="image_preview1">
                                    <?php
                                    if ($ins_bank_passbook == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre1" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $ins_bank_passbook . '" alt="Preview" id="img_pre1" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-1">
                                <label class="col-form-label">
                                    PAN Card
                                    <a href="<?php echo '../../uploading/' . $ins_pan_card; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path2" value="<?php echo $ins_pan_card; ?>">
                            <div id="preview2">
                                <div id="image_preview2">
                                    <?php
                                    if ($ins_pan_card == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre2" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $ins_pan_card . '" alt="Preview" id="img_pre2" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-3">
                                <label class="col-form-label">
                                    Address Proof
                                    <a href="<?php echo '../../uploading/' . $ins_address_proof; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path3" value="<?php echo $ins_address_proof; ?>">
                            <div id="preview3">
                                <div id="image_preview3">
                                    <?php
                                    if ($ins_address_proof == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre3" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $ins_address_proof . '" alt="Preview" id="img_pre3" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-block mt-3">
                                <label class="col-form-label">
                                    Payment Proof
                                    <a href="<?php echo '../../uploading/' . $ins_payment_proof; ?>" download class="ms-3" title="Download">
                                            <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                </label>
                            </div>
                            <input type="hidden" id="img_path3" value="<?php echo $ins_payment_proof; ?>">
                            <div id="preview3">
                                <div id="image_preview3">
                                    <?php
                                    if ($ins_payment_proof == '') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre3" class="imgSize">';
                                    } else {
                                        echo '<img src="../../uploading/' . $ins_payment_proof . '" alt="Preview" id="img_pre3" class="imgSize">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    <!-- </div> -->
                </div>
            </form>
        <?php } else { ?>
            <form>
                <?php if ($DBtable == 'ca_customer') { ?>
                    <!-- need to check this condtion donot uncomment this for now -->
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="col-form-label" for="user_id_name">TA User Id & Name: <span class="ms-2"><?= $ta_ref_no ?></span></label>
                                <!-- <input type="text" class="form-control" id="reference_name" placeholder="Enter User NAme and Id" value="" readonly> -->
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="col-form-label" for="reference_name">TA Reference Name: <span class="ms-2"></span><?= $ta_name ?></label>
                                <!-- <input type="text" class="form-control" id="reference_name" placeholder="No Referance selected for the user" value="  " readonly> -->
                            </div>
                        </div>
                    </div>
                    <?php
                        if ($reference_no) {
                    ?>
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="col-form-label" for="user_id_name">CU User Id & Name: <span class="ms-2"><?= $reference_no ?></span> </label>
                                <!-- <input type="text" class="form-control" id="reference_name" placeholder="Enter User NAme and Id" value=" '.$reference_no.' " readonly> -->
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="col-form-label" for="reference_name">CU Reference Name: <span class="ms-2"><?= $registrant ?></span> </label>
                                <!-- <input type="text" class="form-control" id="reference_name" placeholder="No Referance selected for the user" value=" '.$registrant.' " readonly> -->
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                        } else if ($DBtable != 'chief_techno_enterprise'){ ?>
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="col-form-label" for="user_id_name">User Id & Name: <span class="ms-2"><?= $reference_no ?></span> </label>
                                <!-- <input type="text" class="form-control" id="reference_name" placeholder="Enter User NAme and Id" value=" '.$reference_no.' " readonly> -->
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="col-form-label" for="reference_name">Reference Name: <span class="ms-2"><?= $registrant ?></span> </label>
                                <!-- <input type="text" class="form-control" id="reference_name" placeholder="No Referance selected for the user" value=" '.$registrant.' " readonly> -->
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label class="col-form-label" for="firstname">First Name: <span class="ms-2"><?php echo $firstname; ?></span></label>
                            <!-- <input type="text" class="form-control" id="firstname" placeholder="Enter First Name" value="<?php echo $firstname; ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label class="col-form-label" for="lastname">Last Name: <span class="ms-2"><?php echo $lastname; ?></span></label>
                            <!-- <input type="text" class="form-control" id="lastname" placeholder="Enter Last Name" value="<?php echo $lastname; ?>" readonly> -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label class="col-form-label" for="nominee_name">Nominee Name: <span class="ms-2"><?php echo $nominee_name ? $nominee_name : 'No Nominee Added'; ?></span></label>
                            <!-- <input type="text" class="form-control" id="nominee_name" placeholder="Enter Nominee First Name" value="<?php echo $nominee_name ? $nominee_name : 'No Nominee Added'; ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label class="col-form-label" for="nominee_relation">Nominee Relation: <span class="ms-2"><?php echo $nominee_relation ? $nominee_relation : 'No Nominee Added'; ?></span></label>
                            <!-- <input type="text" class="form-control" id="nominee_relation" placeholder="Enter Nominee Relation" value="<?php echo $nominee_relation ? $nominee_relation : 'No Nominee Added'; ?>" readonly> -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label class="col-form-label" for="email">Email address: <span class="ms-2"><?php echo $email; ?></span></label>
                            <!-- <input type="email" class="form-control" id="email" placeholder="Enter Email address" value="<?php echo $email; ?>"readonly> -->
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label class="col-form-label" for="dob">Date: <span class="ms-2"><?php echo $date_of_birth; ?></span></label>
                            <!-- <input type="date" class="form-control" id="dob" placeholder="Enter date" value="<?php echo $date_of_birth; ?>" readonly> -->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="form-group mb-3">
                            <label class="col-form-label">Gender:
                                <span class="ms-2">
                                    <?php
                                    if ($gender == "male") {
                                        echo 'Male';
                                    } else if ($gender == "female") {
                                        echo 'female';
                                    } else if ($gender == "other") {
                                        echo 'Other';
                                    }
                                    ?>
                                </span></label>
                            <!-- <div class="form-control mt-1">
                                    <label class="radio-inline ms-3"><input type="radio" name="gender" class="gender" id="test1" value="male" <?php //if($gender == "male"){ echo "checked"; } 
                                                                                                                                                ?> disabled>&nbsp;&nbsp;&nbsp;Male</label>
                                    <label class="radio-inline ms-3"><input type="radio" name="gender" class="gender" id="test2" value="female" <?php //if($gender == "female"){ echo "checked"; } 
                                                                                                                                                ?> disabled>&nbsp;&nbsp;&nbsp;Female</label>
                                    <label class="radio-inline ms-3"><input type="radio" name="gender" class="gender" id="test3" value="others" <?php //if($gender == "others"){ echo "checked"; } 
                                                                                                                                                ?> disabled>&nbsp;&nbsp;&nbsp;Other</label>
                                </div> -->
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12 code-mobile">
                        <div class="input-block  col-sm-12">
                            <label for="phone">Phone Number: <span class="ms-2">+<?php echo $contact_no; ?></span></label>
                            <!-- <input type="number" class="form-control" id="phone" placeholder="Enter Phone Number" value="<?php //echo $contact_no; 
                                                                                                                                ?>" readonly> -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label for="country">Country: <span class="ms-2"><?php echo $countryname; ?></span></label>
                            <!-- <input type="text" class="form-control" id="country" placeholder="Enter country" value="<?php //echo $countryname; 
                                                                                                                            ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label for="mystate">State: <span class="ms-2"><?php echo $statename; ?></span></label>
                            <!-- <input type="text" class="form-control" id="mystate" placeholder="Enter state" value="<?php //echo $statename; 
                                                                                                                        ?>" readonly> -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label for="city">City: <span class="ms-2"><?php echo $cityname; ?></span></label>
                            <!-- <input type="text" class="form-control" id="city" placeholder="Enter city" value="<?php //echo $cityname; 
                                                                                                                    ?>" readonly> -->
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-block mb-3">
                            <label for="pin">Pincode: <span class="ms-2"><?php echo $pincode; ?></span></label>
                            <!-- <input type="text" class="form-control" id="pin" placeholder="Pincode" value="<?php //echo $pincode; 
                                                                                                                ?>" readonly> -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="input-block mb-3">
                            <label for="address">Address: <span class="ms-2"><?php echo $address; ?></span></label>
                            <!-- <input type="text" class="form-control" id="address" placeholder="Enter First Name" value="<?php //echo $address; 
                                                                                                                            ?>" readonly> -->
                        </div>
                    </div>
                </div>

                <?php if ($DBtable == 'corporate_agency' || $DBtable == 'ca_travelagency' || $DBtable == 'ca_customer') { ?>
                    <div class="row py-3">
                        <div class="col-lg-12" id="paymentMode">
                            <label>Payment Mode: <span class="ms-2">
                                    <?php
                                    if ($payment_mode == "cash") {
                                        echo 'Cash';
                                    } else if ($payment_mode == "cheque") {
                                        echo 'Cheque';
                                    } else if ($payment_mode == "online") {
                                        echo 'UPI/NEFT';
                                    } else if ($payment_mode == "FOC") {
                                        echo 'Free';
                                    }
                                    ?>
                                </span></label>
                            <div class='d-none'>
                                <input type="radio" id="cashPayment" class="form-check-input payment" name="payment" value="cash" <?php if ($payment_mode == "cash") {
                                                                                                                                        echo 'checked';
                                                                                                                                    } ?> disabled>
                                <label for="cashPayment">Cash</label>
                                <input type="radio" id="chequePayment" class="form-check-input payment ms-2" name="payment" value="cheque" <?php if ($payment_mode == "cheque") {
                                                                                                                                                echo 'checked';
                                                                                                                                            } ?> disabled>
                                <label for="chequePayment">Cheque</label>
                                <input type="radio" id="onlinePayment" class="form-check-input payment ms-2" name="payment" value="online" <?php if ($payment_mode == "online") {
                                                                                                                                                echo 'checked';
                                                                                                                                            } ?> disabled>
                                <label for="onlinePayment">UPI/NEFT</label>
                            </div>
                        </div>

                        <div class="col-lg-12 d-none" id="chequeOpt" style="display:flex; justify-content: space-between;">
                            <div class="col-lg-3 ">
                                <div class="input-block">
                                    <label for="chequeNo">Cheque No: <span class="ms-2"><?php echo $cheque_no; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="chequeNo" placeholder="Enter Cheque Number" value="<?php echo $cheque_no; ?>" readonly> -->
                                </div>
                            </div>

                            <div class="col-lg-3 ">
                                <div class="input-block">
                                    <label for="chequeDate">Cheque Date: <span class="ms-2"><?php echo $cheque_date; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="chequeDate" placeholder="Enter Date On Cheque" value="<?php echo $cheque_date; ?>" readonly> -->
                                </div>
                            </div>

                            <div class="col-lg-3 ">
                                <div class="input-block">
                                    <label for="bankName">Bank Name: <span class="ms-2"><?php echo $bank_name; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="bankName" placeholder="Enter your Bank Name" value="<?php echo $bank_name; ?>" readonly> -->
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 d-none" id="onlineOpt" style="display:flex; justify-content: space-between;">
                            <div class="col-lg-8">
                                <div class="input-block">
                                    <label for="transactionNo">Transaction No: <span class="ms-2"><?php echo $transaction_no; ?></span></label>
                                    <!-- <input type="text" class="form-control" id="transactionNo" placeholder="Enter your Transaction No." value="<?php echo $transaction_no; ?>" readonly> -->
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <div class="row mt-3">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-0">
                            <label for="file1">
                                <b>PROFILE</b>
                                <a href="<?php echo '../../uploading/' . $profile_pic; ?>" download class="ms-3" title="Download">
                                        <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                </a>
                            </label><br />
                        </div>
                        <div id="preview1">
                            <div id="image_preview1">
                                <?php
                                if ($profile_pic == '') {
                                    echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre1">';
                                } else {
                                    echo '<img src="../../uploading/' . $profile_pic . '" alt="Preview" id="img_pre1">';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php if (!in_array($user_type, ['34', '35', '36'])) { ?>
                    <div class="col-md-6 col-sm-12 ">
                        <div class="mb-0">
                            <label for="file2">
                                <b>AADHAR CARD</b>
                                <a href="<?php echo '../../uploading/' . $aadhar_card; ?>" download class="ms-3" title="Download">
                                        <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                </a>
                            </label><br />
                        </div>
                        <div id="preview2">
                            <div id="image_preview2">
                                <?php
                                if ($aadhar_card == '') {
                                    echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre2">';
                                } else {
                                    echo '<img src="../../uploading/' . $aadhar_card . '" alt="Preview" id="img_pre2">';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                <?php if (!in_array($user_type, ['34', '35', '36'])) { ?>
                <div class="row mt-4">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-0">
                            <label for="file3">
                                <b>PAN CARD</b>
                                <a href="<?php echo '../../uploading/' . $pan_card; ?>" download class="ms-3" title="Download">
                                        <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                </a>
                            </label><br />
                        </div>
                        <div id="preview3">
                            <div id="image_preview3">
                                <?php
                                if ($pan_card == '') {
                                    echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre3">';
                                } else {
                                    echo '<img src="../../uploading/' . $pan_card . '" alt="Preview" id="img_pre3">';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-0">
                            <label for="file4">
                                <b>BANK PASSBOOK</b>
                                <a href="<?php echo '../../uploading/' . $bank_passbook; ?>" download class="ms-3" title="Download">
                                        <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                </a>
                            </label><br />
                        </div>
                        <div id="preview4">
                            <div id="image_preview4">
                                <?php
                                if ($bank_passbook == '') {
                                    echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre4">';
                                } else {
                                    echo '<img src="../../uploading/' . $bank_passbook . '" alt="Preview" id="img_pre4">';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4 mb-2">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-0">
                            <label for="file5">
                                <b>VOTING CARD</b>
                                <a href="<?php echo '../../uploading/' . $voting_card; ?>" download class="ms-3" title="Download">
                                        <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                </a>
                            </label><br />
                        </div>
                        <div id="preview5">
                            <div id="image_preview5">
                                <?php
                                if ($voting_card == '') {
                                    echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre5">';
                                } else {
                                    echo '<img src="../../uploading/' . $voting_card . '" alt="Preview" id="img_pre5">';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($DBtable == 'corporate_agency' || $DBtable == 'ca_travelagency' || $DBtable == 'ca_customer') { ?>
                        <div class="col-md-6 col-sm-12 <?=$payment_proof == 'none'?'d-none':''?>">
                            <div class="mb-0">
                                <label for="file6">
                                    <b>PAYMENT PROOF</b>
                                    <?php
                                        if ($payment_proof != 'none') {
                                    ?>
                                    <a href="<?php echo '../../uploading/' . $payment_proof; ?>" download class="ms-3" title="Download">
                                        <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    </a>
                                    <?php
                                        }
                                        if ($payment_proof == 'none') {
                                    ?>
                                    <a href="<?php echo '../../uploading/' . $payment_proof; ?>" download class="ms-3" title="Download">
                                        <i class="fa fa-download fa-1x" aria-hidden="true"></i>
                                    <?php
                                        }
                                    ?>
                                </a>
                                </label><br />
                            </div>
                            <div id="preview6">
                                <div id="image_preview6">
                                    <?php
                                    if ($payment_proof == 'none') {
                                        echo '<img src="../../uploading/not_uploaded.png" alt="Preview" id="img_pre6">';
                                    } else {
                                        echo '<img src="../../uploading/' . $payment_proof . '" alt="Preview" id="img_pre6">';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <?php } ?>
                <!-- <div>
                        <button type="submit" class="btn btn-primary w-md mt-3" id="addBusinessConsultant">Submit</button>
                    </div> -->
            </form>
        <?php } ?>
    </div>
</div>