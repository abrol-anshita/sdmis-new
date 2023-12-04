<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" crossorigin="anonymous"></script>
    <!-- integrity="sha384-5DuXvdptO+cPhI2zke9IbWJQlbB/hnC4Qc10NOdl6czSRT5w7e+LnuoVvpgFmJ76"  -->
<?php else: ?>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/jquery/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/dropzone/dropzone.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/bootbox.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/bootstrap/js/popper.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/slick/js/slick.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/fancybox/js/jquery.fancybox.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/chosen-bootstrap/js/chosen.jquery.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/multi-select/js/multi-select.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/newsbox/js/jquery.bootstrap.newsbox.min.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/cropper/dist/cropper.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/crypto-js/crypto-js.js"></script>

    <!-- End Core Plugins -->

    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/js/app.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/uploadfile.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/registration/registration.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/result-correction/result-correction.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/eservice/eservice.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/exam/exam.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/crop.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/auth.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/yii.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/yii.validation.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/yii.activeForm.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/yii.gridView.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/common/jquery.pjax.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/tma/tma.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/subject-expert/subject-expert.js"></script>
    <script type="text/javascript" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/dev/js/digital-library/digital-library.js"></script>
<?php endif; ?>
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(\Yii::$app->params['httpProtocol']) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
    var encriptionKey = '<?= \Yii::$app->params['hashKey'] ?>';
</script>
<!--<script type="text/javascript">var $zoho= $zoho || {};$zoho.salesiq = $zoho.salesiq || {widgetcode:"13a09f931ffe9f87f175a364fd28b556673aacb73900bfdb2f02432250884997", values:{},ready:function(){}};var d=document;s=d.createElement("script");s.type="text/javascript"; s.id="zsiqscript";s.defer=true;s.src="https://salesiq.zoho.in/widget";t=d.getElementsByTagName("script")[0];t.parentNode.insertBefore(s,t);d.write("<div id='zsiqwidget'></div>");</script>-->
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119475645-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-119475645-1');
</script>
