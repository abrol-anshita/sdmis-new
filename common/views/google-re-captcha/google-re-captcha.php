<?php
$siteKey = Yii::$app->params['siteKey'];

$this->registerJsFile("https://www.google.com/recaptcha/api.js?render=$siteKey", ['position' => \yii\web\View::POS_HEAD]);
$googleCaptchaJs=<<<JS

    grecaptcha.ready(function() {
        grecaptcha.execute("{$siteKey}").then(function(token) {
           document.getElementById("google_recapcha_response").value= token; 
        });
   });
   
JS;
   $this->registerJs($googleCaptchaJs, \yii\web\View::POS_HEAD);
?>
<!-- Required api.js For Google Re-Captcha V3 -->