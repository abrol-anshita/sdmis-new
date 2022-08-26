<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TmaSearchForm',
    'action' => \yii\helpers\Url::toRoute(['tma/upload-tma']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper hide adm-u-pad7_10"  style='display:block;'>
    <ul>
        <div class="col-sm-12 col-md-6 col-lg-4 mb-3 ">
            <li>
                <select name="TmaSearch[course_code]">
                    <option selected disabled> Select Course</option>
                <?php 
                $courses = \common\models\Course::getCourseDropdown();
                // print_r($courses);die;
                foreach( $courses as $code => $name):
                ?>
                    <option value="<?=$code?>"><?=$name?></option>
                <?php endforeach;?>
                </select>
            </li>
        </div>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/tma/upload-tma']) ?>" class="button grey small">Reset</a>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>