<?php
/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
$exceptionMessage = $exception->getMessage();
$messageToDisplay = empty($exceptionMessage) ? $message : $exceptionMessage;
?>
<div class="page-main-content">
    <section class="container">
        <div class="content-wrap">
            <section class="widget__wrapper">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h1><?= Html::encode($this->title) ?></h1>
                        <div role="alert" class="alert alert-danger alert-dismissible fade in">
                            <h4 id="oh-snap-you-got-an-error">Oh snap! You got an error!</h4>
                            <p><?= nl2br($messageToDisplay) ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <a class="button peach" href="<?= \Yii::$app->getHomeUrl() ?>"><i class="fa fa-home"></i> Home</a>
                    </div>
                </div>
            </section>
        </div>
    </section>
</div>