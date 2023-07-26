<?php

use common\models\AcademicYear;
use yii\helpers\Html;
use result\models\Result;

$this->title = 'Upload Exam Result';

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
                                <li class="active"><a href="javascript:void(0);">UPLOAD EXAM RESULT</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="row" style="margin: 10px;">
                                    <div class="col-md-6">
                                        <?=
                                        Html::dropDownList('result_type', NULL, Result::getResultType(NULL), ['class' => 'chzn-select', 'id' => 'result_type', 'prompt' => 'Result Type']);
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?=
                                        Html::dropDownList('exam_year', NULL, AcademicYear::getYear(true), ['class' => 'chzn-select', 'id' => 'exam_year', 'prompt' => 'Exam Year']);
                                        ?>
                                    </div>
                                </div>
                                <div class="row" style="margin: 10px;">
                                    <div class="col-md-6">
                                        <?=
                                        Html::dropDownList('exam_block', NULL, [], ['class' => 'chzn-select', 'id' => 'exam_block', 'prompt' => 'Exam Block']);
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group field-listtype-name has-success">
                                            <input type="text" id="result_date" class="c9n-ippt datepicker" name="result_date"  data-date-format="dd-mm-yyyy" placeholder="Result Declared Date">
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin: 10px;">
                                    <div class="col-md-12">
                                        <div id="publicExamResult" class="tab-pane fade in active">
                                            <form action="javascript:void(0);" id="uploadPublicExam"  class="dropzone">
                                                <input type="hidden" name="_csrf" value="<?= \Yii::$app->request->getCsrfToken() ?>" />
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>