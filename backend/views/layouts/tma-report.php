<?php use yii\helpers\Html; ?>
<?php $this->beginPage() ?>
<!doctype html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?= Html::csrfMetaTags() ?>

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
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
        <!-- Bootstrap CSS -->
        <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" />
        <?php else: ?>
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/css/vendor.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/css/default.css" media="screen" />  
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/css/vendor_v2.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/css/default_v2.css" />  
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/dropzone/css/dropzone.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/toaster/toastr.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multiselect-bootstrap/dist/css/bootstrap-select.min.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/fancybox/dist/jquery.fancybox.min.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/codemirror/codemirror.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/vendors/multi-select-combo-Box/example/css/site.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/vendors/cropper/dist/cropper.min.css" />
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/vendors/sumo-select/sumoselect.min.css" />
        <?php endif; ?>
        <style type="text/css">
            body {
                background: #eeeeee none repeat scroll 0 0;
                font-family: 'NunitoSemiBold', Arial, sans-serif;
                font-size: 14px;
            }
            .header {
                background: #ffffff none repeat scroll 0 0;
                border-bottom: 2px solid rgba(0,0,0,0.15);
                padding: 15px;
                text-align: center;
            }
            .header .logo {
                max-width: 320px;
            }
            .body-content__wrapper {
                background: #fff none repeat scroll 0 0;
                -webkit-box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                -moz-box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                -ms-box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                -webkit-border-radius: 6px;
                -moz-border-radius: 6px;
                -ms-border-radius: 6px;
                border-radius: 6px;
                margin: 2.5rem 0;
                padding: 2.25rem
            }
            .body-content__wrapper .main-title{
                color: #023e86;
                font-size: 22px;
                line-height: 2.1rem;
            }
            .body-content__wrapper .table-customized {
                border: 1px solid #dee2e6;
            }
            .body-content__wrapper .table-customized th {
                background: #f7f7f7 none repeat scroll 0 0;
                font-family: 'NunitoExtraBold', Arial, sans-serif;
            }
            .body-content__wrapper .table-customized .total-highlight {
                background: #f4e6d8 none repeat scroll 0 0;
                font-family: 'NunitoExtraBold', Arial, sans-serif;
            }
            .body-content__wrapper .filters ul {
                list-style: none;
                padding: 0px;
                display: -webkit-box;
                display: -moz-box;
                display: -ms-flexbox;
                display: -webkit-flex;
                display: flex;
                margin: 0 -10px;
            }

            .body-content__wrapper .filters ul li {
                flex: 1 0 auto;
                margin: 0 10px;
            }
            .body-content__wrapper .filters ul li .form-group .form-control:focus {
                box-shadow: none;
            }
            .body-content__wrapper .filters ul li.action-btn {
                max-width: 150px;
            }
            .body-content__wrapper .filters ul li.action-btn .button {
                background: #023e86 none repeat scroll 0 0;
                width: 100%;
                border: none;
                color: #ffffff;
                -webkit-border-radius: 4px;
                -moz-border-radius: 4px;
                -ms-border-radius: 4px;
                border-radius: 4px;
                height: 38px;
                cursor: pointer;
            }
            @media screen and (max-width: 567px) {
                .body-content__wrapper .filters ul {
                    -webkit-flex-direction: column;
                    -moz-flex-direction: column;
                    -ms-flex-direction: column;
                    flex-direction: column;
                    -webkit-box-orient: vertical;
                    -moz-box-orient: vertical;
                    -ms-box-orient: vertical;
                    box-orient: vertical;
                }
                .body-content__wrapper .filters ul li.action-btn {
                    max-width: 100%;
                    margin-bottom: 20px; 
                }
            }
        </style>
        <?php $this->head() ?>
    </head>
    <body>
        <?php $this->beginBody() ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 p-0">
                    <div class="header">
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/NIOSlogo_MoE_without_ISO_2025.png" alt="NIOS-logo" class="img-fluid logo" />
                    </div>
                </div>
            </div>
        </div>
        <?= $content ?>
        <!-- Optional JavaScript -->
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
            <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>"></script>
        <?php endif; ?>
        <?= $this->render('partials/_javascript.php') ?>

        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>