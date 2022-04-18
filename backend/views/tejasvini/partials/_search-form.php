<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'logStudentProfileSearchForm',
            'action' => \yii\helpers\Url::toRoute(['tejasvini/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['LogStudentProfileSearch']) && !empty($searchParams['LogStudentProfileSearch'])) ? "style='display:block;'": "" ?>>
    <ul>        
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) : ?>
            <li>
                <?=
                        $form->field($model, 'studyCenterId', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Name'
            ])->label(FALSE)
            ?>
        </li>        
        <li>
            <?=
            $form->field($model, 'email')->textInput([
                'placeholder' => 'Email'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'mobile')->textInput([
                'autofocus' => true,
                'placeholder' => 'Mobile',
            ])->label(False)
            ?>
        </li>        
        <li>
        <?=
            $form->field($model, 'medium_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                    common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
            )->label(FALSE);
        ?>
        </li>
        <li>
            <?=
                $form->field($model, 'status', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([0 => 'Pending', 1 => 'Approved', '2' => 'Rejected'], ['class' => 'chzn-select', 'prompt' => 'Select Status']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['tejasvini/index']) ?>" class="button grey small has-margin-left-10">Reset</a>
         </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['tejasvini/export']) ?>" class="button yellow small has-margin-left-10">Export</a>
         </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>