<?php 
include_once('include/function.php');

$load = $_POST['imgid'];
$retid = $_POST['retid'];
echo $load;
if($retid == 'true') {
    echo $obj->sis_multifile_upload( $load );
} else {
    echo $obj->sis_file_upload( $load );
}

?>
<script>
$(document).ready(
    function(e) {
        $('#image-upload-form').on(
            'submit',
            (
                function(e) {
                    e.preventDefault();
                    $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                                    $(".progress-bar").width(percentComplete + '%');
                                    $(".progress-bar").html(percentComplete+'%');
                                }
                            }, false);
                            return xhr;
                        },
                        url: '<?= SITEURL ?>admin/upload.php',
                        type: 'POST',
                        data: new FormData(this),
                        contentType: false,
                        cache: false,
                        processData: false,
                        beforeSend: function(){
                            $(".progress-bar").width('0%');
                            $('#uploadStatus').html('<img src="images/loading.gif"/>');
                        },
                        error:function(){
                            $('#uploadStatus').html('<p style="color:#EA4335;">File upload failed, please try again.</p>');
                        },
                        success: function(data) {
                            $('#targetLayer').html(data);
                            $('#uploadStatus').html('<p style="color:#28A74B;">File has uploaded successfully!</p>');
                        },
                        error: function(data) {
                            console.log('error');
                            console.log(data);
                        }
                    });
                }
            )
        );
    }
);
</script>