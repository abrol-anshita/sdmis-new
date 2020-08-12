<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'VideoGalleryForm',
    'action' => \yii\helpers\Url::toRoute(['video-gallery/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['VideoGallerySearch']) && !empty($searchParams['VideoGallerySearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'title')->textInput([
                    'placeholder' => 'Title'
                ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>