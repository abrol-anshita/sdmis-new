<?php
/* @var $this \yii\web\View */
/* @var $content string */
use yii\helpers\Html;
use yii\helpers\Url;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= Html::csrfMetaTags() ?>
        <?php header( 'X-FRAME-OPTIONS: SAMEORIGIN' ); ?>
        <title><?= Html::encode($this->title) ?> - National Institute of Open Schooling</title>
        <meta name="description" content="<?= Html::encode($this->title) ?>" />
        <link rel="icon" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon.ico" type="image/x-icon"/>
        <link rel="shortcut icon" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon.png" /> 
        <link rel="apple-touch-icon-precomposed" sizes="57x57" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon/apple-touch-icon-72x72.png" /> 
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon/apple-touch-icon-114x114" /> 
        <meta name="apple-mobile-web-app-capable" content="yes" />

        <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
            <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>" />
        <?php else: ?>
            <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/vendor.css" /> 
            <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/default.css" media="screen" />
            <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/dependency.css" media="screen" />
        <?php endif; ?>
        <?php $this->head() ?>
    </head>
    <body class="body <?= isset(Yii::$app->params['bodyClass']) ? Yii::$app->params['bodyClass'] : '' ?>">
        <?php $this->beginBody() ?>
        <?= $this->render('partials/_header.php') ?>
        <div class="clearfix"></div>
        <?= $content ?>
        <div class="clearfix"></div>
        <div class="float__wrapper hidden-print">
            <a href="<?= Url::toRoute(['/home/index']); ?>" class="pulse3"><span class="fa fa-home"></span></a>
        </div>
        <div class="backTo__top hidden-print">Top</div> 
        <?= $this->render('partials/_footer.php') ?>
        <?= $this->render('partials/_javascript.php') ?>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
