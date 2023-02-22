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
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
        <?= Html::csrfMetaTags() ?>
        <?php header( 'X-FRAME-OPTIONS: SAMEORIGIN' ); ?>
        <title><?= Html::encode($this->title) ?></title>
        <link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-16x16.png">
        <link rel="manifest" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
        <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] == 'PROD'): ?>
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>" />
        <?php else: ?>
            <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/vendors.css" />
            <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/default.css" media="screen" />
            <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/plugins/cropper/dist/cropper.css" media="screen" />
        <?php endif;?>
        <script type="application/ld+json">
        {
          "@context" : "http://schema.org",
          "@type" : "LocalBusiness",
          "name" : "National Institute of Open Schooling",
          "image" : "https://d39vpsp5tn2021.cloudfront.net/static/dist/images/banner/banner-1V2.jpg",
          "telephone" : "1800-180-9393",
          "email" : "sap.nios@gmail.com",
          "address" : {
            "@type" : "PostalAddress",
            "streetAddress" : "National Institute of Open Schooling, A-24/25, Institutional Area, Sector - 62, NOIDA, District Gautam Budh Nagar",
            "addressRegion" : "Uttar Pradesh",
            "addressCountry" : "India",
            "postalCode" : "201309"
          },
          "url" : "https://sdmis.nios.ac.in/",
          "aggregateRating" : {
            "@type" : "AggregateRating",
            "ratingValue" : "4.5"
          }
        }
        </script>
        <?php $this->head() ?>
    </head>
    <body class="body <?= isset(Yii::$app->params['bodyClass']) ? Yii::$app->params['bodyClass'] : '' ?>"> 
        <?php $this->beginBody() ?>
        <?php if( Yii::$app->session->has('ijos_header') && (Yii::$app->session['ijos_header'])): ?>
            <?= $this->render('partials/_header-ijos.php') ?>
            <?php   Yii::$app->session->remove('ijos_header'); ?>
        <?php else: ?>
            <?= $this->render('partials/_header.php') ?>
        <?php endif;?>
        <div class="clearfix"></div>
        <div class="page-bodySection">
            <div id="globalLoader" class="loading__wrapper theme3 hide d-print-none">
                <div class="loading__spinner"> 
                    <div class="loader"> 
                        <span><img width="24" height="24" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/loading.svg"></span> 
                        <span class="text">Please wait ...</span> 
                    </div> 
                </div>
                <div class="loading__spinner-overlay"></div>
            </div>
            <?= $content ?>
        </div>
        <div id="uploadImageModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal modal__wrapper fade" id="cropImageModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true"></div>
        <?= $this->render('partials/_footer.php') ?>
        <?= $this->render('partials/_javascript.php') ?>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
