<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
<?php else: ?>

    <!-- Begin Core Plugins -->
<!--   <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/jquery.min.js"></script> -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/jquery-v3.5.1.min.js"></script>  
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/moment-2.29.4.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/prettify.js"></script>

    <!-- End Page Level Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap/js/popper.min.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap/js/bootstrap.min.js"></script>-->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap/js/bootstrap-v4.3.1.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/dropzone/dropzone.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap-modal.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap-modalmanager.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootbox.min.js"></script>

    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>

<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/new-bootstrap-datepicker/js/moment.js"></script>-->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/new-bootstrap-datepicker/js/moment-2.29.4.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/new-bootstrap-datepicker/js/bootstrap-datetimepicker.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/handlebars-v4.0.5.js"></script>-->
     <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/handlebars-v4.7.7.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/toaster/toastr.min.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multiselect-bootstrap/dist/js/bootstrap-select.min.js"></script>-->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multiselect-bootstrap/dist/js/bootstrap-select-v1.13.6.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/chosen-bootstrap/js/chosen.jquery.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/initial/initial.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multi-select/js/multi-select.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/plugins/jquery.redirect/jquery.redirect.js"></script>-->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/fancybox/dist/jquery.fancybox.min.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/highcharts/highcharts.js"></script>-->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/highcharts/highcharts-v11.1.0.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/codemirror/codemirror.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multi-select-combo-Box/example/js/jquery.selectlistactions.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/cropper/dist/cropper.min.js"></script> 
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/crypto-js/crypto-js.js"></script> 
   
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/jquery.sumoselect.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/app.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/app_new.js"></script>
    
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/examcenter/examcenter.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/home.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/status.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/app.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.gridView.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/jquery.pjax.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.validation.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.activeForm.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/flash-message.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/uploadfile.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/student.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/crop.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/auth.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/template.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/location/location.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/academic-year/academic-year.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/block-date/block-date.js"></script>
    
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/examcenter/admin-exam-center.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/user/user.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/examcenter/calendar.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/examiner/examiner.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/regional/regional.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/verifier/verifier.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/mpdd/mpdd.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/csc-wallet/csc-wallet.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/exam/exam-center.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/exam/attendance.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/student-eservice/student-eservice.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/student-result-correction/student-result-correction.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/report/account.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/study-center/study-center.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/study-center/pcp.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/study-center/tma-allocation.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/study-center/ai.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/tma/tma.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/obe-result/obe-result.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/center-registration/center-registration.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/exam-on-demand/exam-on-demand.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/report/report.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/award-entry/award-entry.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/toc-manager/toc-manager.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/transaction/transaction.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/summative-assessment/summative.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/pcp-allocation/pcp-allocation.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/subject-expert/subject-expert.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/dashboard-notification/index.js"></script>

<?php endif; ?>
    
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(\Yii::$app->params['httpProtocol']) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
    var encriptionKey = '<?= \Yii::$app->params['hashKey'] ?>';
</script>