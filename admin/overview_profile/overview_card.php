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

                
                <?php
                    $isNewUserType = in_array((string)$user_type, ['34', '35', '36'], true);
                    $isPaymentTable = in_array($DBtable, [
                        'corporate_agency',
                        'ca_travelagency',
                        'ca_customer'
                    ], true);

                    $uploadPath = '../../uploading/';
                    $defaultPreview = $uploadPath . 'not_uploaded.png';
                ?>

                <!-- ==========================================
                    PAYMENT DETAILS
                ========================================== -->

                <?php if ($isPaymentTable) { ?>

                    <div class="document-section mt-4">

                        <div class="document-section-header">
                            <div>
                                <h4><i class="fa fa-credit-card me-2" style="color:#536de8;"></i>Payment Information</h4>
                                <p>Payment mode and transaction details.</p>
                            </div>
                        </div>

                        <div class="row g-4">

                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="document-card">
                                    <div class="document-card-header">
                                        <div class="document-card-title">
                                            <i class="fa fa-money"></i> Payment Mode
                                        </div>
                                    </div>
                                    <h5 class="mb-0">
                                        <?php
                                        if ($payment_mode == "cash") {
                                            echo 'Cash';
                                        } elseif ($payment_mode == "cheque") {
                                            echo 'Cheque';
                                        } elseif ($payment_mode == "online") {
                                            echo 'UPI/NEFT';
                                        } elseif ($payment_mode == "FOC") {
                                            echo 'Free';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </h5>
                                </div>
                            </div>

                            <?php if ($payment_mode == 'cheque') { ?>

                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="document-card">
                                        <div class="document-card-title mb-3">
                                            <i class="fa fa-file-text"></i> Cheque Number
                                        </div>
                                        <h5><?php echo htmlspecialchars($cheque_no ?? '', ENT_QUOTES, 'UTF-8'); ?></h5>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="document-card">
                                        <div class="document-card-title mb-3">
                                            <i class="fa fa-calendar"></i> Cheque Date
                                        </div>
                                        <h5><?php echo htmlspecialchars($cheque_date ?? '', ENT_QUOTES, 'UTF-8'); ?></h5>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="document-card">
                                        <div class="document-card-title mb-3">
                                            <i class="fa fa-university"></i> Bank Name
                                        </div>
                                        <h5><?php echo htmlspecialchars($bank_name ?? '', ENT_QUOTES, 'UTF-8'); ?></h5>
                                    </div>
                                </div>

                            <?php } ?>

                            <?php if ($payment_mode == 'online') { ?>

                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="document-card">
                                        <div class="document-card-title mb-3">
                                            <i class="fa fa-exchange"></i> Transaction Number
                                        </div>
                                        <h5><?php echo htmlspecialchars($transaction_no ?? '', ENT_QUOTES, 'UTF-8'); ?></h5>
                                    </div>
                                </div>

                            <?php } ?>

                        </div>
                    </div>

                <?php } ?>


                <!-- ==========================================
                    PROFILE DOCUMENTS
                ========================================== -->

                <?php

                    $profileDocuments = [
                        [
                            'title' => 'Profile',
                            'field' => 'profile_pic',
                            'file_id' => 'file1',
                            'preview_id' => 'preview1',
                            'image_id' => 'img_pre1',
                            'icon' => 'fa-user'
                        ]
                    ];

                    if (!$isNewUserType) {

                        $profileDocuments[] = [
                            'title' => 'Aadhar Card',
                            'field' => 'aadhar_card',
                            'file_id' => 'file2',
                            'preview_id' => 'preview2',
                            'image_id' => 'img_pre2',
                            'icon' => 'fa-id-card'
                        ];

                        $profileDocuments[] = [
                            'title' => 'PAN Card',
                            'field' => 'pan_card',
                            'file_id' => 'file3',
                            'preview_id' => 'preview3',
                            'image_id' => 'img_pre3',
                            'icon' => 'fa-credit-card'
                        ];

                        $profileDocuments[] = [
                            'title' => 'Bank Passbook',
                            'field' => 'bank_passbook',
                            'file_id' => 'file4',
                            'preview_id' => 'preview4',
                            'image_id' => 'img_pre4',
                            'icon' => 'fa-university'
                        ];

                        $profileDocuments[] = [
                            'title' => 'Voting Card',
                            'field' => 'voting_card',
                            'file_id' => 'file5',
                            'preview_id' => 'preview5',
                            'image_id' => 'img_pre5',
                            'icon' => 'fa-address-card'
                        ];

                        if ($isPaymentTable) {
                            $profileDocuments[] = [
                                'title' => 'Payment Proof',
                                'field' => 'payment_proof',
                                'file_id' => 'file6',
                                'preview_id' => 'preview6',
                                'image_id' => 'img_pre6',
                                'icon' => 'fa-file-text'
                            ];
                        }
                    }

                ?>

                    <div class="document-section mt-4">

                        <div class="document-section-header">
                            <div>
                                <h4><i class="fa fa-folder-open me-2" style="color:#536de8;"></i>Profile Documents</h4>
                                <p>View and download submitted profile documents.</p>
                            </div>

                            <span class="badge rounded-pill px-3 py-2"
                                style="background:#eef2ff;color:#536de8;">
                                <i class="fa fa-shield me-1"></i> Document Records
                            </span>
                        </div>

                        <div class="row g-4">

                            <?php foreach ($profileDocuments as $document) {

                                $field = $document['field'];
                                $fileName = isset($$field) ? trim((string)$$field) : '';

                                $hasFile = (
                                    $fileName !== '' &&
                                    strtolower($fileName) !== 'none'
                                );

                                $fileUrl = $uploadPath . implode(
                                    '/',
                                    array_map('rawurlencode', explode('/', $fileName))
                                );

                                $previewUrl = $hasFile ? $fileUrl : $defaultPreview;
                            ?>

                            <div class="col-lg-4 col-md-6 col-sm-12">

                                <div class="document-card">

                                    <div class="document-card-header">

                                        <div class="document-card-title">
                                            <i class="fa <?php echo htmlspecialchars($document['icon']); ?>"></i>
                                            <?php echo htmlspecialchars($document['title']); ?>
                                        </div>

                                        <?php if ($hasFile) { ?>
                                            <a href="<?php echo htmlspecialchars($fileUrl); ?>"
                                            download="<?php echo htmlspecialchars(basename($fileName)); ?>"
                                            class="document-download"
                                            title="Download Document">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        <?php } ?>

                                    </div>

                                    <div id="<?php echo $document['preview_id']; ?>" class="document-preview">

                                        <div id="image_<?php echo $document['preview_id']; ?>"
                                            style="width:100%;height:100%;">

                                            <img src="<?php echo htmlspecialchars($previewUrl); ?>"
                                                alt="<?php echo htmlspecialchars($document['title']); ?>"
                                                id="<?php echo $document['image_id']; ?>"
                                                onerror="this.onerror=null;this.src='<?php echo $defaultPreview; ?>';">

                                        </div>

                                    </div>

                                    <?php if ($hasFile) { ?>
                                        <span class="document-status">
                                            <i class="fa fa-check-circle"></i> Uploaded
                                        </span>
                                    <?php } else { ?>
                                        <span class="document-status missing">
                                            <i class="fa fa-minus-circle"></i> Not Uploaded
                                        </span>
                                    <?php } ?>

                                </div>

                            </div>

                            <?php } ?>

                        </div>

                    </div>


                    <!-- ==========================================
                        ETE / STE / CTE DOCUMENTS
                    ========================================== -->

                <?php if ($isNewUserType) {

                    $documents = [];

                    $sql = "SELECT *
                            FROM documents
                            WHERE user_id = :user_id
                            ORDER BY id DESC
                            LIMIT 1";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([':user_id' => $id]);

                    $documents = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

                    $documentItems = [
                        ['title'=>'Nominee Profile', 'field'=>'nominee_profile', 'file_id'=>'file3', 'preview_id'=>'preview3', 'image_id'=>'img_pre3', 'icon'=>'fa-user'],
                        ['title'=>'Aadhar Card', 'field'=>'aadhar_card', 'file_id'=>'file4', 'preview_id'=>'preview4', 'image_id'=>'img_pre4', 'icon'=>'fa-id-card'],
                        ['title'=>'PAN Card', 'field'=>'pan_card', 'file_id'=>'file5', 'preview_id'=>'preview5', 'image_id'=>'img_pre5', 'icon'=>'fa-credit-card'],
                        ['title'=>'Bank Passbook / Cancelled Cheque', 'field'=>'cancelled_cheque_bank_passbook', 'file_id'=>'file6', 'preview_id'=>'preview6', 'image_id'=>'img_pre6', 'icon'=>'fa-university'],
                        ['title'=>'Resume / CV', 'field'=>'resume_cv', 'file_id'=>'file7', 'preview_id'=>'preview7', 'image_id'=>'img_pre7', 'icon'=>'fa-file-text'],
                        ['title'=>'Address Proof', 'field'=>'address_proof', 'file_id'=>'file8', 'preview_id'=>'preview8', 'image_id'=>'img_pre8', 'icon'=>'fa-map-marker'],
                        ['title'=>'Professional Profile', 'field'=>'professional_profile', 'file_id'=>'file9', 'preview_id'=>'preview9', 'image_id'=>'img_pre9', 'icon'=>'fa-briefcase'],
                        ['title'=>'Business Profile', 'field'=>'business_profile', 'file_id'=>'file10', 'preview_id'=>'preview10', 'image_id'=>'img_pre10', 'icon'=>'fa-building'],
                        ['title'=>'Income Proof', 'field'=>'income_proof', 'file_id'=>'file11', 'preview_id'=>'preview11', 'image_id'=>'img_pre11', 'icon'=>'fa-money'],
                        ['title'=>'Payment Proof', 'field'=>'payment_proof', 'file_id'=>'file12', 'preview_id'=>'preview12', 'image_id'=>'img_pre12', 'icon'=>'fa-file-text'],
                        ['title'=>'Other Document', 'field'=>'other_document', 'file_id'=>'file13', 'preview_id'=>'preview13', 'image_id'=>'img_pre13', 'icon'=>'fa-folder-open']
                    ];

                ?>

                    <div class="document-section mt-4">

                        <div class="document-section-header">
                            <div>
                                <h4><i class="fa fa-folder-open me-2" style="color:#536de8;"></i>Documents & Verification</h4>
                                <p>View and download submitted verification documents.</p>
                            </div>

                            <span class="badge rounded-pill px-3 py-2"
                                style="background:#eef2ff;color:#536de8;">
                                <i class="fa fa-shield me-1"></i> Document Records
                            </span>
                        </div>

                        <div class="row g-4">

                            <?php foreach ($documentItems as $document) {

                                $field = $document['field'];

                                $fileName = isset($documents[$field])
                                    ? trim((string)$documents[$field])
                                    : '';

                                $hasFile = (
                                    $fileName !== '' &&
                                    strtolower($fileName) !== 'none'
                                );

                                $fileUrl = $uploadPath . implode(
                                    '/',
                                    array_map('rawurlencode', explode('/', $fileName))
                                );

                                $previewUrl = $hasFile ? $fileUrl : $defaultPreview;

                            ?>

                            <div class="col-lg-4 col-md-6 col-sm-12">

                                <div class="document-card">

                                    <div class="document-card-header">

                                        <div class="document-card-title">
                                            <i class="fa <?php echo htmlspecialchars($document['icon']); ?>"></i>
                                            <?php echo htmlspecialchars($document['title']); ?>
                                        </div>

                                        <?php if ($hasFile) { ?>
                                            <a href="<?php echo htmlspecialchars($fileUrl); ?>"
                                            download="<?php echo htmlspecialchars(basename($fileName)); ?>"
                                            class="document-download"
                                            title="Download Document">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        <?php } ?>

                                    </div>

                                    <div id="<?php echo $document['preview_id']; ?>" class="document-preview">

                                        <div id="image_<?php echo $document['preview_id']; ?>"
                                            style="width:100%;height:100%;">

                                            <img src="<?php echo htmlspecialchars($previewUrl); ?>"
                                                alt="<?php echo htmlspecialchars($document['title']); ?>"
                                                id="<?php echo $document['image_id']; ?>"
                                                onerror="this.onerror=null;this.src='<?php echo $defaultPreview; ?>';">

                                        </div>

                                    </div>

                                    <?php if ($hasFile) { ?>
                                        <span class="document-status">
                                            <i class="fa fa-check-circle"></i> Uploaded
                                        </span>
                                    <?php } else { ?>
                                        <span class="document-status missing">
                                            <i class="fa fa-minus-circle"></i> Not Uploaded
                                        </span>
                                    <?php } ?>

                                </div>

                            </div>

                            <?php } ?>

                        </div>

                    </div>

                <?php } ?>

                <!-- <div>
                        <button type="submit" class="btn btn-primary w-md mt-3" id="addBusinessConsultant">Submit</button>
                    </div> -->
            </form>
        <?php } ?>
    </div>
</div>