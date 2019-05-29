<?php
$this->title = 'Result Details';
?>
<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="fullwidth ">
            <a class="button blue pull-right small" href="<?= \yii\helpers\Url::toRoute(['result/index']) ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
        </div> 
        <?= $this->render('partials/_result.php', ['result' => $result]) ?>
    </div>
</section>


