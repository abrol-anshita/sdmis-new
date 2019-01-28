<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
<?php else: ?>
    <!-- Begin Core Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/moment.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/prettify.js"></script>

    <!-- End Page Level Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/dropzone/dropzone.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap-modal.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap-modalmanager.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootbox.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/handlebars-v4.0.5.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/toaster/toastr.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multiselect-bootstrap/dist/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/chosen-bootstrap/js/chosen.jquery.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/initial/initial.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multi-select/js/multi-select.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/plugins/jquery.redirect/jquery.redirect.js"></script>-->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/fancybox/dist/jquery.fancybox.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/highcharts/highcharts.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/codemirror/codemirror.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/jquery-cropper/dist/cropper.js"></script> Cropper.js is required 
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/jquery-cropper/dist/jquery-cropper.js"></script>-->
 
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/app.js"></script>

    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/app.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.gridView.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/jquery.pjax.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.validation.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/yii.activeForm.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/flash-message.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/home.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/uploadfile.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/common/result-analytics.js"></script>
    
<?php endif; ?>
    
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(\Yii::$app->params['httpProtocol']) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>