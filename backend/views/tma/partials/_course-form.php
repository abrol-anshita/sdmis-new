<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TmaSearchForm',
    'action' => \yii\helpers\Url::toRoute(['tma/upload-tma']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper hide adm-u-pad7_10"  style='display:block;'>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">                
                    <select class="chzn-select" name="TmaSearch[course_code]" >
                        <option> Select Course</option>
                    <?php 
                    $courses = \common\models\Course::getCourseDropdown();
                    // print_r($courses);die;
                    foreach( $courses as $code => $name):
                    ?>
                        <option value="<?=$code?>"><?=$name?></option>
                    <?php endforeach;?>
                    </select>
                </div>
            </div>
        </div>
            <div class="filters-wrapper__action">
                <div class="adm-c-button cml-10">
                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                    <a href="<?= yii\helpers\Url::toRoute(['/tma/upload-tma']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
                </div>
            </div>
    </div>        
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>