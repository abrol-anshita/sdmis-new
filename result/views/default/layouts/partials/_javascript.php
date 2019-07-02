<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
<?php else: ?>
    <!-- Begin Core Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/js/moment.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/js/prettify.js"></script>

    <!-- End Page Level Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/bootstrap/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/dropzone/dropzone.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/bootstrap-modal.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/bootstrap-modalmanager.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/bootbox.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/handlebars-v4.0.5.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/toaster/toastr.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/initial/initial.js"></script>
<!--    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/plugins/jquery.redirect/jquery.redirect.js"></script>-->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/highcharts/highcharts.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js"></script>
    
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/chosen-bootstrap/js/chosen.jquery.min.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
 
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/js/app.js"></script>

    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/app.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/yii.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/yii.gridView.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/jquery.pjax.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/yii.validation.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/yii.activeForm.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/flash-message.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/home.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/uploadfile.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/result-analytics.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dev/js/common/result.js"></script>
    
<?php endif; ?>
    
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(\Yii::$app->params['httpProtocol']) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>