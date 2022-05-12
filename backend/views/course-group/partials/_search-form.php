<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'CourseGroupSearchForm',
    'action' => \yii\helpers\Url::toRoute(['course-group/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper hide adm-u-pad7_10" <?= (isset($searchParams['CourseGroupSearch']) && !empty($searchParams['CourseGroupSearch'])) ? "style='display:block;'": "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">
                        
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
         </div>
        <div class="form-grider design1">
         <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
         <?=
                $form->field($model, 'parent_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\CourseGroup::getParentCourseListDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Parent Group']
                )->label(FALSE);
            ?>
        </div>
    </div>
 </div>
    
         <div class="form-grider design1">
             <div class="cop-form--container">
                 <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   
                        <?=
                            $form->field($model, 'name')->textInput([
                                'placeholder' => 'Name',
                                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date'
                            ])->label(FALSE)
                        ?>
                     </div>
                 </div>
            </div>
    
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                   <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'type' => 'submit']) ?>
                   <!-- <a href="/admin/cms/form/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a> -->
                </div>
        </div>
        <div class="adm-c-button cml-10">
         <a href="/course/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
        </div>
     </div>
     </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
                      