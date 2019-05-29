
<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
<?php else:?>
<!-- Begin Core Plugins -->
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dist/vendors/jquery/js/jquery.min.js"></script>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dist/vendors/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dist/vendors/bootstrap/js/bootstrap.min.js"></script> 
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<!-- End Page Level Plugins -->

<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dist/js/app.js"></script>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dev/js/result.js"></script>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dev/js/yii.activeForm.js"></script>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dev/js/yii.gridView.js"></script>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dev/js/yii.js"></script>
<script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath']?>/dev/js/yii.validation.js"></script>
<?php endif;?>
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(\Yii::$app->params['httpProtocol']) ?>';
</script>