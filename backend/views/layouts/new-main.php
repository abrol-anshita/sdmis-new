<?php
use yii\bootstrap\Html;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <link rel="shortcut icon" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/favicon/favicon.png" />
        <link rel="icon" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/favicon/favicon.svg" sizes="any" type="image/svg+xml" />
        <link rel="apple-touch-icon-precomposed" sizes="57x57" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/favicon/apple-icon-57x57.png" />
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/favicon/apple-icon-72x72.png" />
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/favicon/apple-icon-114x114.png" />
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/favicon/apple-icon-144x144.png" />
        <link rel="manifest" href="<?= Yii::$app->params['newStaticHttpPath'] ?>favicon/site.webmanifest">
        <link rel="mask-icon" href="<?= Yii::$app->params['newStaticHttpPath'] ?>favicon/safari-pinned-tab.svg" color="#5bbad5">
        <meta name="msapplication-TileColor" content="#da532c">
        <meta name="theme-color" content="#ffffff">

        <!-- Stylesheet -->
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/css/vendors.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" />
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/css/default.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" media="screen" />
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/plugins/bootstrap-datepicker/js/bootstrap-datepicker.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" media="screen" />
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/plugins/dropzone/css/dropzone.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" media="screen" />
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/plugins/fancybox/dist/jquery.fancybox.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" media="screen" />
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['newStaticHttpPath'] ?>/plugins/bootstrap-datetimepicker-master/css/bootstrap-datetimepicker.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" media="screen" />
        <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700" rel="stylesheet">  
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet"> 
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/vendors/sumo-select/sumoselect.min.css" />
        <style>
            .c-review-section__list--field {
                max-width : 300px !important;
            }
        </style>

        <?php $this->head() ?>
    </head>
    <body class="body top--menu <?= isset($this->params['bodyClass']) ? $this->params['bodyClass'] : '' ?>">
        <?php $this->beginBody() ?>
        <?php if (!Yii::$app->user->isGuest): ?>
         <?= $this->render('partials/new-main/_header.php') ?>
        <?php endif; ?>
        <?= $content ?>
        <?= $this->render('partials/new-main/_footer.php') ?>
        <?= $this->render('partials/new-main/_javascript.php') ?>
        <div id="globalLoader" style="display:none" >
            <div class="loading__spinner"> 
                <div class="loader"> 
                    <span><img width="24" height="24" src="<?= \Yii::$app->params['newStaticHttpPath'] ?>/images/loading.svg"></span> 
                    <span class="text">Please wait ...</span> 
                </div> 
            </div>
            <div class="loading__spinner-overlay" style="z-index:999 !important;"></div>
        </div>
        <div id="examCenterModal"  class="modal c-modal designone size-600 fade show" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel"></div>
        <?= $this->render('partials/new-main/_notification-modal.php') ?>
        <?php $this->endBody() ?>
    </body>
    <style>
   
     .loading__spinner {
        position: fixed;
        top: 50%;
        left: 50%;
        -webkit-transform: translate(-50%, -50%);
        -moz-transform: translate(-50%, -50%);
        -o-transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        transform: translate(-50%, -50%);
        z-index: 100;
        text-align: center
 }
 .loading__spinner-overlay {
        position: fixed;
        width: 100%;
        height: 100%;
        background: rgba(44, 44, 58, .5) none repeat scroll 0 0;
        z-index: 99;
        left: 0;
        top: 0
 }
 .loading__spinner .loader span {
        display: block
 }
 .loading__spinner .loader .text {
        color: #fff
 }
 .loading__wrapper {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%
 }
 .loading__wrapper .loading__spinner,
 .loading__wrapper .loading__spinner-overlay {
        position: absolute
 }
 .loading__wrapper.theme2 {
        position: relative
 }
 .loading__wrapper.theme2 .loading__spinner {
        position: relative;
        margin-bottom: 20px;
        top: 0;
        -webkit-transform: translate(-50%, 0);
        -moz-transform: translate(-50%, 0);
        -o-transform: translate(-50%, 0);
        -ms-transform: translate(-50%, 0);
        transform: translate(-50%, 0)
 }
 .loading__wrapper.theme2 .loading__spinner-overlay {
        display: none
 }
 .loading__wrapper.theme2 .loading__spinner .loader .text {
        color: #43546d
 }
 .loading__wrapper.theme3 .loading__spinner {
        position: fixed;
        width: 400px;
        height: 225px;
        background: #fff none repeat scroll 0 0;
        -webkit-box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, .2);
        -moz-box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, .2);
        -ms-box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, .2);
        box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, .2);
        padding: 40px 25px 25px
 }
 .loading__wrapper.theme3 .loading__spinner-overlay {
        background: rgba(255, 255, 255, .8) none repeat scroll 0 0;
        left: -230px;
        width: calc(100% + 230px)
 }
 
    </style>
</html>

<?php $this->endPage() ?>
