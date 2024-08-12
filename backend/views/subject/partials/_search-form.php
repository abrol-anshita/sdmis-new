<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;

$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'userSearchForm',
            'action' => \yii\helpers\Url::toRoute(['subject/index']),
            'method' => 'GET',
        ]);
$showSearchCls = (isset($searchParams['SubjectSearch']) && array_filter($searchParams['SubjectSearch'])) ? "" : "hide";
?>
    
<div class="filters-wrapper  adm-u-pad7_10 <?= $showSearchCls ?>">
   
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        
            <div class="form-grider design1">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="form-group field-subjectsearch-code">

<!--                        <input type="text" id="subjectsearch-code" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="SubjectSearch[code]" autofocus="" placeholder="Code">

                        <p class="help-block help-block-error"></p>-->
                         <?=
                            $form->field($model, 'code')->textInput([
                                'placeholder' => 'Code',
                                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'maxlength' => true,
                            ])->label(FALSE)
                        ?>
                    </div>  
                </div>
            </div>
            <div class="form-grider design1">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="form-group field-subjectsearch-course_code">

<!--                        <select id="subjectsearch-course_code" class="chzn-select" name="SubjectSearch[course_code]" style="display: none;">
                            <option value="">Select Course</option>
                            <?php $data = common\models\Course::getCourseDropdown(); ?>
                            <?php foreach($data as $value => $title) : ?>
                                <option value="<?= $value ?>" <?= $model->course_code == $value ? 'selected' : '' ?> ><?= $title;?></option>
                            <?php endforeach; ?>
                             <option value="">Select Course</option>
                            <option value="2">Secondary</option>
                            <option value="3">Senior Secondary</option> 
                        </select>-->
                        <?=
                            $form->field($model, 'course_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                            )->label(FALSE);
                        ?>
                    </div>            
                </div>
            </div>
            <div class="form-grider design1">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="form-group field-subjectsearch-name">

<!--                        <input type="text" id="subjectsearch-name" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="SubjectSearch[name]" autofocus="" placeholder="Name">

                        <p class="help-block help-block-error"></p>-->
                        <?=
                            $form->field($model, 'name')->textInput([
                                'placeholder' => 'Name',
                                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'maxlength' => true,
                            ])->label(FALSE)
                        ?>
                    </div>            
                </div>
            </div>


            <div class="form-grider design1">
                <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="form-group field-subjectsearch-is_practical">

<!--                        <select id="subjectsearch-is_practical" class="chzn-select" name="SubjectSearch[is_practical]" style="display: none;">
                            <option value="">Is Practical</option>
                            <?php $data = ['1' => 'Yes', '0' => 'No']; ?>
                            <?php foreach($data as $value => $title) : ?>
                                <option value="<?= $value ?>" <?= (!in_array($model->is_practical,[null,""],true) && $model->is_practical == $value) ? 'selected' : '' ?> ><?= $title;?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="help-block help-block-error"></p>-->
                        <?=
                          $form->field($model, 'is_practical', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(['1' => 'Yes', '0' => 'No'], ['class' => 'chzn-select', 'prompt' => 'Is Practical']
                            )->label(FALSE);
                          ?>
                    </div>            
                </div>
                </div>
            </div>

            <div class="filters-wrapper__action">
                <div class="adm-c-button cml-10">
                    <button type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1" name="button">Search</button>                
                    <a href="/subject/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
                </div>
            </div>
        </div>
   
</div>
      <?php \yii\bootstrap\ActiveForm::end(); ?>