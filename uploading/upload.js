
var uploadUrl = "../../uploading/upload.php";
var uploadTermsUrl = "../../uploading/upload.php";
var transactuploadUrl = "../uploading/upload.php";
var uploadUrlUpgrade = "../../uploading/upload.php";

//employee BCH and BDM pics upload
// ** Profile Pic upload **
$('#profile_pic').change(function(){
    var folder = 'profile_pic';
    
    var file_data = $('#profile_pic').prop('files')[0];   
    var form_data = new FormData();                  
    form_data.append('file', file_data);
    form_data.append('folder',folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData:false,
        success: function(data){
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#profile_pic').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#profile_pic').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#profile_pic').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#profile_pic').val('');
            }else{
                $("#preview1").show();
                $("#img_pre1").attr("src","../../uploading/"+data);
                $("#img_path1").val(data);
            }
                
        }
    });
});

// ** Id proof Pic upload **
$('#id_proof').change(function(){
    var folder = 'id_proof';

    var file_data = $('#id_proof').prop('files')[0];   
    var form_data = new FormData();                  
    form_data.append('file', file_data);
    form_data.append('folder',folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData:false,
        success: function(data){
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#id_proof').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#id_proof').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#id_proof').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#id_proof').val('');
            }else{
                $("#preview2").show();
                $("#img_pre2").attr("src","../../uploading/"+data);
                $("#img_path2").val(data);
            }
        }
    });
});

// ** Bank Passbook Pic upload **
$('#bank_details').change(function(){
    var folder = 'passbook';

    var file_data = $('#bank_details').prop('files')[0];   
    var form_data = new FormData();                  
    form_data.append('file', file_data);
    form_data.append('folder',folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData:false,
        success: function(data){
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#bank_details').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#bank_details').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#bank_details').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#bank_details').val('');
            }else{
                $("#preview3").show();
                $("#img_pre3").attr("src","../../uploading/"+data);
                $("#img_path3").val(data);
            }
        }
    });
});

// ** cheque/transact pic TA top up**
$('#upload_cheque').change(function () {
    
    var folder = 'tatopup';

    var file_data = $('#upload_cheque').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: transactuploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_cheque').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_cheque').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_cheque').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_cheque').val('');
            }else{
                $("#previewcheque").show();
                $("#previewcheque1").attr("src", "../uploading/" + data);
                $("#previewcheque2").val(data);
            }
            
        }
    });
});

// ** Profile Pic upload  For BM BC CBD CA/TE TA CU**
$('#upload_file1').change(function () {
    var folder = 'profile_pic';

    var file_data = $('#upload_file1').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_file1').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file1').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file1').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file1').val('');
            }else{
                $("#preview1").show();
                $("#img_pre1").attr("src","../../uploading/"+data);
                $("#img_path1").val(data);
            }
        }
    });
});

// ** Aadhar Card Pic upload **
$('#upload_file2').change(function () {
    var folder = 'aadhar';

    var file_data = $('#upload_file2').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_file2').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file2').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file2').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file2').val('');
            }else{
                $("#preview2").show();
                $("#img_pre2").attr("src","../../uploading/"+data);
                $("#img_path2").val(data);
            }
        }
    });
});

// ** PAN Card Pic upload **
$('#upload_file3').change(function () {
    var folder = 'pancard';

    var file_data = $('#upload_file3').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
           if(data == 1){
                alert("Upload Failed");
                $('#upload_file3').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file3').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file3').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file3').val('');
            }else{
                $("#preview3").show();
                $("#img_pre3").attr("src","../../uploading/"+data);
                $("#img_path3").val(data);
            }
        }
    });
});

// ** Bank Passbook Pic upload **
$('#upload_file4').change(function () {
    var folder = 'passbook';

    var file_data = $('#upload_file4').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_file4').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file4').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file4').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file4').val('');
            }else{
                $("#preview4").show();
                $("#img_pre4").attr("src","../../uploading/"+data);
                $("#img_path4").val(data);
            }
        }
    });
});

// ** Voting Card Pic upload **
$('#upload_file5').change(function () {
    var folder = 'voting';

    var file_data = $('#upload_file5').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_file5').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file5').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file5').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file5').val('');
            }else{
                $("#preview5").show();
                $("#img_pre5").attr("src","../../uploading/"+data);
                $("#img_path5").val(data);
            }
        }
    });
});

// ** Payment Proof Pic upload   **
$('#upload_file6').change(function () {
    var folder = 'payment';

    var file_data = $('#upload_file6').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_file6').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file6').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file6').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file6').val('');
            }else{
                $("#preview6").show();
                $("#img_pre6").attr("src","../../uploading/"+data);
                $("#img_path6").val(data);
            }
        }
    });
});

// ** use also for franchisee and institution upgrade **
$('#upload_file_upgrade').change(function () {
    var folder = 'payment';

    var file_data = $('#upload_file_upgrade').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrlUpgrade,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_file_upgrade').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file_upgrade').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file_upgrade').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file_upgrade').val('');
            }else{
                $("#preview6").show();
                $("#img_pre6").attr("src","../../uploading/"+data);
                $("#img_path6").val(data);
            }
        }
    });
});

// ** Payment Proof Pic upload (overview)**
$('#upload_file61').change(function () {
    var folder = 'payment';

    var file_data = $('#upload_file61').prop('files')[0];
    var form_data = new FormData();
    form_data.append('file', file_data);
    form_data.append('folder', folder);
    $.ajax({
        url: uploadUrl,
        type: "POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            // console.log(data);
            if(data == 1){
                alert("Upload Failed");
                $('#upload_file61').val('');
            }else if(data == 2){
                alert("Invalid file Extension");
                $('#upload_file61').val('');
            }else if(data == 3){
                alert("Please select File");
                $('#upload_file61').val('');
            }else if(data == 4){
                alert("File size is greater then 2 MB");
                $('#upload_file61').val('');
            }else{
                
                $("#preview61").show();
                $("#img_pre61").attr("src","../../../uploading/"+data);
                $("#img_path61").val(data);
            }
        }
    });
});

//terms and condition upload for customer from overview profile page in Terms and condition tab
$('#terms_condition').change(function () {

    var folder = 'terms_condition';

    var file_data = $(this).prop('files')[0];

    if (!file_data) {
        return;
    }

    // Validate PDF extension
    if (file_data.type !== 'application/pdf' &&
        !file_data.name.toLowerCase().endsWith('.pdf')) {

        Swal.fire('Invalid File', 'Please select a PDF file.', 'warning');

        $(this).val('');
        return;
    }

    // Validate file size (2 MB)
    if (file_data.size > 2 * 1024 * 1024) {

        Swal.fire('File Too Large', 'File size must not exceed 2 MB.', 'warning');

        $(this).val('');
        return;
    }

    var form_data = new FormData();

    form_data.append('file', file_data);
    form_data.append('folder', folder);

    $.ajax({

        url: uploadTermsUrl,
        type: 'POST',

        data: form_data,

        contentType: false,
        cache: false,
        processData: false,

        success: function (data) {

            data = String(data).trim();

            if (data == '1') {

                Swal.fire('Upload Failed', 'Unable to upload file.', 'error');

                $('#terms_condition').val('');

            } else if (data == '2') {

                Swal.fire('Invalid File', 'Invalid file extension.', 'warning');

                $('#terms_condition').val('');

            } else if (data == '3') {

                Swal.fire('No File', 'Please select a file.', 'warning');

                $('#terms_condition').val('');

            } else if (data == '4') {

                Swal.fire('File Too Large', 'File size is greater than 2 MB.', 'warning');

                $('#terms_condition').val('');

            } else {

                var pdfUrl = '../../uploading/' + data;

                // Save uploaded PDF path
                $('#img_pathTerms').val(data);

                // Show PDF preview
                $('#pdf_preTerms').attr('src', pdfUrl).show();

                $('#viewTermsPdf').attr('href', pdfUrl).show();

                $('#previewTerms').show();

                // Enable submit button
                $('#terms_condition_submit').prop('disabled', false);

            }

        },

        error: function () {

            Swal.fire('Error', 'Something went wrong while uploading.', 'error');

            $('#terms_condition').val('');

        }

    });

});