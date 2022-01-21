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
        <li>
            <?=
            $form->field($model, 'search')->textInput([
                'placeholder' => 'Username/Name'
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
                $form->field($model, 'role_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Role::rolesArr(), ['class' => 'chzn-select', 'prompt' => 'Select Role']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'status', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([0 => 'Inactive', 10 => 'Active'], ['class' => 'chzn-select', 'prompt' => 'Select Status']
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