<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/favicon-16x16.png">
        <link rel="manifest" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
        <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/deploy/app.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>" />
        <?php else: ?>
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/css/vendor.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/css/default.css" media="screen" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/dropzone/css/dropzone.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/vendors/toaster/toastr.css" />
    
    <?php endif; ?>

        <?php $this->head() ?>
        <script>
            const onloadCallback = function() {
              console.log("reCAPTCHA has loaded!");
              grecaptcha.reset();
            };
        </script>
        <script async src="https://www.google.com/recaptcha/api.js?onload=onloadCallback”></script>
<!--        <script src="https://www.google.com/recaptcha/api.js?render=6Lc07T4iAAAAADsnW1ZXbEz0GUissRcasTnSS4Nj" async defer></script>-->
        <script>
            grecaptcha.ready(function() {
                grecaptcha.execute("6Lc07T4iAAAAADsnW1ZXbEz0GUissRcasTnSS4Nj").then(function(token) {
                document.getElementById("google_recapcha_response").value= token; 
                });
        });
        </script> 
    </head>
    <body class="<?= isset($this->params['bodyClass']) ? $this->params['bodyClass'] : '' ?>">
        <?php $this->beginBody() ?>
        <section id="viewport">
            <div class="page-container">
                <!-- sidebar section -->
                <?= (!\Yii::$app->user->isGuest) ? $this->render('partials/_sidebar-navigation.php') : '' ?>

                <div class="page__content-wrapper">
                    <div class="page__content-inner">
                        <!-- Top header section -->
                        <?= $this->render('partials/_header.php') ?>
                        <!-- Inner pages body render here -->
                        <?= $content ?>
                    </div>
                </div>
            </div>
        </section>    
        <div id="uploadImageModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel"></div>
        <div id="loadModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel"></div>
        <div id="globalLoader" style="display:none">
            <div class="loading__spinner"> 
                <div class="loader"> 
                    <span><img width="24" height="24" src="<?= \Yii::$app->params['staticHttpPath'] ?>/default/dist/images/loading.svg"></span> 
                    <span class="text">Please wait ...</span> 
                </div> 
            </div>
            <div class="loading__spinner-overlay" style="z-index:999 !important;"></div>
        </div>
        <?= $this->render('partials/_javascript.php') ?>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
