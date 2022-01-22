<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'SubjectExpertSearchSearchForm',
            'action' => \yii\helpers\Url::toRoute(['subject-expert/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['SubjectExpertSearch']) && !empty($searchParams['SubjectExpertSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'search')->textInput([
                'placeholder' => 'Name'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'applicationNo')->textInput([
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
                'placeholder' => 'Mobile'
            ])->label(FALSE)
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
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>