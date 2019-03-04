<?php
$this->title = 'Analytics';

$this->registerJs('AnalyticsController.dashboard();');
?>
<?= $this->render('/default/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content hide">
    <div class="container">
        <div class="content-wrap">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/default/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="row">
                        <div class="col-md-6">
                            <div id="publicExamStats" data-stats='<?= \yii\helpers\Json::encode($publicExam) ?>' style="min-width: 310px; height: 400px; max-width: 600px; margin: 0 auto"></div>                   
                        </div>
                        <div class="col-md-6">
                            <div id="onDemandExamStats" data-stats='<?= \yii\helpers\Json::encode($onDemandExam) ?>' style="min-width: 310px; height: 400px; max-width: 600px; margin: 0 auto"></div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
             </div>
    </div>
</div>