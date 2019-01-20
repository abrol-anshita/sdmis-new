<?php
$this->title = 'Public Exam Result';

$this->registerJs('HomeController.uploadResult();');
?>
<?= $this->render('/default/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <?= $this->render('/default/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="tabbable__custom">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="<?= yii\helpers\Url::toRoute(['home/public-exam-result']) ?>">PUBLIC EXAM</a></li>
                                <li ><a href="<?= yii\helpers\Url::toRoute(['home/on-demand-result']) ?>">ON DEMAND EXAM</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="publicExamResult" class="tab-pane fade in active">
                                    <form action="javascript:void(0);" id="uploadPublicExam"  class="dropzone">
                                        <input type="hidden" name="exam_type"  value="<?= \common\models\ResultStats::EXAM_TYPE_PUBLIC ?>" />
                                        <input type="hidden" name="_csrf" value="<?= \Yii::$app->request->getCsrfToken() ?>" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>