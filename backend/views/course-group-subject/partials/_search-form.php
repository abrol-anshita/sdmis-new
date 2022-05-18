<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'CourseSearchForm',
    'action' => \yii\helpers\Url::toRoute(['course-group-subject/index']),
    'method' => 'GET',
]);
?>

<div class="filters-wrapper  hide adm-u-pad7_10 " <?= (isset($searchParams['CourseGroupSubjectSearch']) && !empty($searchParams['CourseGroupSubjectSearch'])) ? "style='display:block;'": "" ?>>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
  <div class="form-grider design1">
    <div class="cop-form--container">
      <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
        <?=
                $form->field($model, 'course_group_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                    ['' => 'Select Course Group']+common\models\CourseGroup::getParentCourseListDropdown(), ['class' => 'chzn-select']
                )->label(FALSE);
            ?>
      </div>
    </div>
  </div>
  <div class="form-grider design1">
    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
      <div class="cog-select">
        <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['' => 'Select Subject']+  common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select']
                    )->label(FALSE);
                ?>
      </div>
    </div>
  </div>
  <div class="adm-c-button cml-10">
    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
  </diV>
  <div class="adm-c-button cml-10">
    <?= \yii\helpers\Html::submitButton('Reset', ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1', 'type' => 'submit']) ?>
  </diV>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>