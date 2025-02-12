<!DOCTYPE html>
<body class="error-page">
    <style>
        .error-page {
            background: url(error-background-img.png);
            background-repeat:repeat-x;
            background-size:cover;
        }
        .c-errorpagewrap {
            width: 100%;
            height: 100%;
            padding-top:50px;
            padding-bottom:50px;
           
           
        }
        .c-errorpagewrap .error-img {
            width: 100%;
            text-align: center;
            margin-bottom: 30px;
        }
        .c-errorpagewrap .error-img .u-error-oops{
            display: inline-block;
            max-width: 90%;
            height: auto;
        }

        .c-errorpagewrap .error-contnent-secion {
             max-width: 800px;
             width: auto;
             margin: auto;
        }
        .c-errorpagewrap .error-contnent-secion .headtext {
            color:red;
            font-size: 30px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 12px;
        }
        .c-errorpagewrap .error-contnent-secion .text-content {
            font-size: 20px;
            font-weight: 600;
            text-align: center;
            padding:0px 50px;
        }
        .c-errorpagewrap .error-contnent-secion .buttonsection {
            width: 100%;
            text-align: center;
            padding-top: 30px;
        }
        .c-errorpagewrap .error-contnent-secion .buttonsection .link {
            display: inline-block;
            width: 120px;
            padding:10px;
            color:white;
            font-weight: 700;
            text-align: center;
            margin-left:5px;
            margin-right:5px;
        }
        .c-errorpagewrap .error-contnent-secion .buttonsection .link.green {
            background-color: green;
        }
        .c-errorpagewrap .error-contnent-secion .buttonsection .link.red {
            background-color: red;
        }

    </style>
   <?php
    /* @var $this yii\web\View */
    /* @var $name string */
    /* @var $message string */
    /* @var $exception Exception */

    use yii\helpers\Html;

    $this->title = $name;
    $payTmaLateFee = false;
    $exceptionHeadTitle = '';
    if(Yii::$app->session->hasFlash('exceptionHeadingTitle')){
        $exceptionHeadTitle = Yii::$app->session->getFlash('exceptionHeadingTitle');
    }

    ?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
    <div class="c-errorpagewrap">
        <div  class="error-img"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/error-img3.png" class="u-error-oops"/></div>
        <div class="error-contnent-secion">
            <?php if (!empty($exceptionHeadTitle)):?>
                <h2 class="headtext"><strong><?= nl2br(Html::encode($exceptionHeadTitle)) ?></strong></h2>
                <h3 class="text-danger" style="font-size: 20px;font-weight: 700;text-transform: uppercase;text-align: center;margin-bottom: 12px;"> <?= nl2br(Html::encode($message)) ?></h2>
            <?php else:?>
                <h2 class="headtext"> <?= nl2br(Html::encode($message)) ?></h2>
            <?php endif;?>
            <div class="buttonsection"><a href="<?= \Yii::$app->request->referrer ?>" class="link green">Go TO Home</a></div>
            <?php if (Yii::$app->session->hasFlash('showPayButton')){ $payTmaLateFee = true; }?>
            <?php if ($payTmaLateFee): ?>
                <div class="buttonsection"><a href="/registration/tma" class="link red">Pay Tma Late Fee</a></div>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>