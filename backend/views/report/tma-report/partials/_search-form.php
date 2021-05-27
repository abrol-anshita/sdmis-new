<?php

use common\models\Regional;
use common\models\report\TmaReports;

$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'TmaReports',
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" style='display:block;'>
    <ul>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li>
                <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <li>
                <?=
                        $form->field($model, 'received_by', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                TmaReports::getTmsStatusDropdown(), ['class' => 'chzn-select']
                        )->label(FALSE);
                ?>
            </li>
         <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'c9n-ippt ',
                'placeholder' => 'Enrollment No',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
            <li class="action-button">
                <input type="submit" class="button blue small exportStudent" value="Search" formaction="<?php // $link; ?>">
            </li>
            <li class="action-button">
               <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'button blue small resetForm', 'type' => 'reset']) ?>
           </li>

    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>

