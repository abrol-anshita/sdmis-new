<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'userSearchForm',
            'action' => \yii\helpers\Url::toRoute(['subject-expert/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['UserSearch']) && !empty($searchParams['UserSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) : ?>
            <li>

                <?=
                        $form->field($model, 'regionalCenterCode', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(false)
                ?>

            </li>
        <?php endif; ?>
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
            $form->field($model, 'search')->textInput([
                'placeholder' => 'Name'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'application_no')->textInput([
                'placeholder' => 'Application No'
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
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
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
                ->dropDownList([0 => 'Inactive', 1 => 'Active'], ['class' => 'chzn-select', 'prompt' => 'Select Status']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['subject-expert/index']) ?>" class="button grey small has-margin-left-10">Reset</a>
         </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>