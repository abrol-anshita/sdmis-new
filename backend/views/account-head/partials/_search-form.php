<?php
use common\models\AccountHead;

$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'AccountHeadForm',
    'action' => \yii\helpers\Url::toRoute(['account-head/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['AccountHeadSearch']) && !empty($searchParams['AccountHeadSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'code')->textInput([
                    'placeholder' => 'Code'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'title')->textInput([
                    'placeholder' => 'Title'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'parent_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                    AccountHead::getParentCodes(), ['class' => 'chzn-select', 'prompt' => 'Select Parent']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::a('Reset', ['/account-head/index'], ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
