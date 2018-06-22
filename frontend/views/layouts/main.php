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
        <title><?= Html::encode($this->title) ?></title>
        <link rel="shortcut icon" href="<?= Yii::$app->params['staticHttpPath']?>/dist/images/favicon/favicon.svg" />  

        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath']?>/dist/css/vendors.css" />
        <link type="text/css" rel="stylesheet" href="<?= Yii::$app->params['staticHttpPath']?>/dist/css/default.css" media="screen" />
        <?php $this->head() ?>
    </head>
    <body class="body <?= isset(Yii::$app->params['bodyClass']) ? Yii::$app->params['bodyClass'] : '' ?>"> 
        <?php $this->beginBody() ?>
        <?= $this->render('partials/_header.php') ?>
        <div class="clearfix"></div>
        <div class="page-bodySection">
            <?= $content ?>
        </div>
        <div id="uploadImageModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel"></div>
        <?= $this->render('partials/_footer.php') ?>
        <?= $this->render('partials/_javascript.php') ?>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
