<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('TmaController.createUpdate()');

?>

<div class="container">
    <div class="row">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>        
            <div class="fullwidth">
                <a class="button blue pull-right small" style="margin-bottom: 15px;" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?> 
        <div class="col-lg-12">
            <div class="table-responsive scrolling ">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="25%"  style="text-align:center; vertical-align:middle; font-weight:bold;">STUDENT NAME</th>
                            <th width="25%" style="text-align:center; vertical-align:middle; font-weight:bold;">ENROLLMENT NO</th>
                            <th width="25%" style="text-align:center; font-weight:bold;"> SUBJECT NAME</th>
                            <th width="25%" style="text-align:center; font-weight:bold;">MEDIUM NAME</th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                    <?php 
                        $studentName = $model->student->name;
                        $enrollment_no = $model->student->enrollment_no;
                        $subjectCode = $model->subject_code;
                        $subjectName = $model->subjectCode->name;
                        $mediumName = !empty($model->tmaMediumCode->name) ? $model->tmaMediumCode->name : '-';
                    
                    ?>
                        <td width="25%"  style="text-align:center; "><?= $studentName; ?></td>
                        <td width="25%" style="text-align:center;"><?= $enrollment_no;  ?></td>
                        <td width="25%" style="text-align:center;"><?= $subjectCode.'-'.$subjectName; ?></td>
                        <td width="25%" style="text-align:center;"><?= $mediumName; ?></td>
                    </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <?php 
                $cdnPath = !empty($model->tmaMedia->cdn_path) ? $model->tmaMedia->cdn_path : '';
            
            ?>
            <object data="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>#toolbar=0" type="application/pdf"  width="100%" height="700">
                alt : <a href="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>">tma.pdf</a>
            </object>
        </div>
    </div>
    <?php
        $form = ActiveForm::begin([
            'id' => 'tmaMarksForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
        $readonly = true;
        if(Yii::$app->user->hasSubjectExpertRole() && $model->tma_evaluation_status == \common\models\StudentSubject::IS_TMA_EVALUATED_NO){
            $readonly = false;
        }
    ?>
    <?php if($model->tma_evaluation_status == \common\models\StudentSubject::IS_TMA_EVALUATED_NO){ ?>
    <div class="row">
        <div class="checkbox pull-left field-RememberMe">
            <label>
                
                <span for="RememberMe">TMA not checked, when it is checked your marks will appear hear.</span>
               
            </label>
        </div>
    </div>
    <?php } ?>
    <?php if($model->tma_evaluation_status == \common\models\StudentSubject::IS_TMA_EVALUATED_YES){ ?>
    <div class="row" style="margin-bottom: 30px;">
        <div class="checkbox pull-left field-RememberMe">
            <label>
                <input id="declaration" class="js-tmaChecked" name="tma_marking_checkbox" value="1" type="checkbox">
                <span for="RememberMe">Click here to open Marking menu.</span>
               
            </label>
        </div>
    </div>
    
    <div class="row js-tmaMarkingContainer hide">
        <div class="col-12">
            <div class="is__accordion">
                <div class="row"> 
                    
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_q1_mark', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Tma Question 1 Marks', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Tma Question 1 Marks</label>');
                        ?>
                    </div>
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_q2_mark', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Tma Question 2 Marks', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Tma Question 2 Marks</label>');
                        ?>
                    </div>
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_q3_mark', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Tma Question 3 Marks', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Tma Question 3 Marks</label>');
                        ?>
                    </div>
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_q4_mark', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Tma Question 4 Marks', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Tma Question 4 Marks</label>');
                        ?>
                    </div>
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_q5_mark', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Tma Question 5 Marks', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Tma Question 5 Marks</label>');
                        ?>
                    </div>
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_q6_mark', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Tma Question 6 Marks', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Tma Question 6 Marks</label>');
                        ?>
                    </div>
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_marks', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Total Marks', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Total Marks</label>');
                        ?>
                    </div>
                    <div class="col-4">                 
                        <?=
                                $form->field($model, 'tma_comments', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textArea(['placeholder' => 'Tma Comments', 'class' => 'form-control is__form__field', 'readonly' =>true])
                                ->label('<label class="is__form__label">Tma Comments</label>');
                        ?>
                    </div>
                    
                </div>  
            </div>
        </div>
    </div>
    <?php } ?>
</div>
<?php ActiveForm::end(); ?>
