<?php 
if($obj->sis_check_adminauth( ) == 'success') { ?>

            </div>
        </div>
    </div>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/lib/tinymce/js/tinymce/tinymce.min.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/vendor/chartsjs/Chart.min.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/js/dashboard-charts.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/js/script.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/js/upload.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/js/admin.js"></script>
    
    <script>
    tinymce.init({
        selector: "textarea.siseditor",
        plugins: "lists advlist autolink autoresize charmap code emoticons hr image insertdatetime link media paste preview searchreplace table textpattern toc visualblocks visualchars wordcount quickbars",
        toolbar: "formatselect | fontselect | fontsizeselect | bold italic underline strikethrough backcolor | numlist bullist | alignleft aligncenter alignright alignjustify | removeformat | code",
        insertdatetime_element: true,
        browser_spellcheck: true,
        contextmenu: false,
        entity_encoding: "raw",
        menubar: false,
        setup: function (editor) {
            editor.on('change', function (e) {
                editor.save();
            });
        }
      });
    </script>
</body>
</html>
<?php } 
$obj->close(); ?>