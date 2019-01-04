<?php
$this->title = 'Upload Result';

?>
<?= $this->render('/default/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/default/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="tabbable__custom">
                        <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#publicExamResult">Public Exam Result</a></li>
                            <li><a data-toggle="tab" href="#onDemandResult">On Demand Result</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="publicExamResult" class="tab-pane fade in active">
                                <form action="javascript:void(0);" id="public_exam_dropzone"  class="dropzone">
                                    <input type="hidden" name="exam_type"  value="public_exam" />
                                    <input type="hidden" name="_csrf" value="<?= \Yii::$app->request->getCsrfToken() ?>" />
                                </form>
                            </div>
                            <div id="onDemandResult" class="tab-pane fade">

                                <form action="javascript:void(0);" id="ondemand_exam_dropzone"  class="dropzone">
                                    <input type="hidden" name="exam_type"  value="ondemand_exam" />
                                    <input type="hidden" name="_csrf"  id="csrfToken" value="<?= \Yii::$app->request->getCsrfToken() ?>" />
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>