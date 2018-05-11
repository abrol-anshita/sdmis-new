<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=1525227481470"></script>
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

    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/status.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/app.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/yii.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/yii.gridView.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/jquery.pjax.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/yii.validation.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/yii.activeForm.js"></script>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/common/flash-message.js"></script>
    
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/app.js"></script>
    

    <!------------------------location js---------->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dev/js/location/location.js"></script>
    
     
<?php endif; ?>
    
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>