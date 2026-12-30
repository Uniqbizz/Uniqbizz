<?php
    $date = date('Y');
    include (__DIR__.'/urls.php');
?>

<footer class="footer">
    <div class="footer-container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <div class="comp_name">
                    <p class="mb-0">
                        © <span class="current-year">2023</span>
                        Bizzmirth Holidays Pvt. Ltd. 
                    </p>
                    <p class="mb-2">All rights reserved.</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="d-flex justify-content-between gap-14 flex-wrap policy-link">
                    <a href="../../privatePolicy.php" class="mt-2">Privacy Policy</a>
                    <a href="../../terms-condition.php" class="mt-2">Terms & Conditions</a>
                    <a href="../../cancellation.php" class="mt-2">Refund Policy</a>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-12 col-12">
                <div class="d-flex justify-content-center gap-2">
                    <p class="mt-2">Follow us on </p>
                    <a href="https://www.instagram.com/bizzmirthholidays/"><img src="<?= $base_url ?>assets/images/instagram.png" alt="Instagram" class="insta-icon"></a>
                </div>
            </div>
        </div>
    </div>
</footer>