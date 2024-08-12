<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'MissingDocumentSearchForm',
    'action' => \yii\helpers\Url::toRoute(['media/process/missing']),
    'method' => 'GET',
]);
?>

<div class="filters-wrapper" <?= (isset($searchParams['MissingDocumentSearch']) && !empty($searchParams['MissingDocumentSearch'])) ? "style='display:block;'" : "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'placeholder' => 'Enrollment Number',
                'maxlength' => true,
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([
                            common\models\StudentDocument::PHOTO => 'Photo',
                            common\models\StudentDocument::SIGNATURE => 'Signature'
                                ], ['class' => 'chzn-select']
                        )->label(false)
                ?>
            </div>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>