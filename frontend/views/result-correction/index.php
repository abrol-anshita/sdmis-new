<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('ResultCorrectionController.createUpdate();');
$this->title = 'Result Correction';
?>
<?php
$form = ActiveForm::begin([
            'id' => 'CorrectionForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__section-head"> Result Correction Screen for Stream <?= Yii::$app->student->identity->stream_code ?> | 
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class ="scLocation ">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title"> Details</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">                                         
                                        <div class="col-12">
                                            <?=
                                                $form->field($model, 'subject', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])

                                                ->dropDownList(\common\models\StudentSubject::getStudentSubject(Yii::$app->student->identity->id,['isAppear'=>TRUE]), ['class' => 'chzn-search chznSearchSingle subject', 'prompt' => "Choose Subject"])
                                                ->label('<span class="is__form__label--title">Select Subject</span>');
                                            ?>
                                        </div>
                                       <div class="col-12">
                                            <?=
                                                $form->field($model, 'result_correction', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ResultCorrection::getList(), ['class' => 'chzn-search chznSearchSingle correction','prompt' => "Choose Correction Type"])
                                                ->label('<span class="is__form__label--title">Select Correction Type</span>');
                                            ?>
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                        <?= $this->render('partials/_payment-gateway'); ?>
                        <div class="is__accordion__paging white--bg ">
                            <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php ActiveForm::end(); ?>
