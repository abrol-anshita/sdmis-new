<?php 
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'publicExamSearchForm',
            'method' => 'GET',
        ]);
?>


<div class="filters-wrapper hide adm-u-pad7_10"> <?= (isset($searchParams['AccountSearchForm']) && !empty($searchParams['AccountSearchForm'])) ? "style='display:block;'" : "" ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
                </div>
             </div>


             <div class="filters-wrapper__action mt-3">
            <div class="adm-c-button cml-10">
             

            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>

            <input type="submit" class="btn btn-dark  adm-u-pad15_22 mb-1 exportStudent" value="Export" formaction="<?= Url::to([$export]); ?>">
            <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1  resetForm', 'type' => 'reset']) ?>     
        </div>
        </div>
         </div>
     </div>



<?php \yii\bootstrap\ActiveForm::end(); ?>

