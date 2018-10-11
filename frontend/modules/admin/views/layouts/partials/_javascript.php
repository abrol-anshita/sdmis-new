<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
<?php else: ?>
    <!-- Begin Core Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/js/moment.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/js/prettify.js"></script>

    <!-- End Page Level Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/bootstrap/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/dropzone/dropzone.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/bootstrap-modal.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/bootstrap-modalmanager.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/bootbox.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/handlebars-v4.0.5.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/toaster/toastr.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/multiselect-bootstrap/dist/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/chosen-bootstrap/js/chosen.jquery.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/initial/initial.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/multi-select/js/multi-select.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dist/plugins/jquery.redirect/jquery.redirect.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/fancybox/dist/jquery.fancybox.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/highcharts/highcharts.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/codemirror/codemirror.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/jquery-cropper/dist/cropper.js"></script> Cropper.js is required 
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/vendors/jquery-cropper/dist/jquery-cropper.js"></script>-->
 
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/js/app.js"></script>
    
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/home.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/status.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/app.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/yii.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/yii.gridView.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/jquery.pjax.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/yii.validation.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/yii.activeForm.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/flash-message.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/uploadfile.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/student.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/common/template.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/location/location.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/academic-year/academic-year.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/block-date/block-date.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/examcenter/examcenter.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/examcenter/admin-exam-center.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/user/user.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/examcenter/calendar.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/examiner/examiner.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/regional/regional.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/verifier/verifier.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/mpdd/mpdd.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/csc-wallet/csc-wallet.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/exam/exam-center.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/exam/attendance.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dev/js/student-eservice/student-eservice.js"></script>
<?php endif; ?>
    
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>/admin';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>