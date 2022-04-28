<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'VideoGalleryForm',
    'action' => \yii\helpers\Url::toRoute(['video-gallery/index']),
    'method' => 'GET',
    'options' => ['class'  => 'widget__wrapper-searchFilter'],
]);
?>
<div class="filters-wrapper " <?= (isset($searchParams['VideoGallerySearch']) && !empty($searchParams['VideoGallerySearch'])) ? "style='display:block;'": "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
            <div class="form-group field-cmsgroupsearch-name">
            <?=
                $form->field($model, 'title')->textInput([
                    'placeholder' => 'Title',
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                    
                ])->label(FALSE)
            ?>
        </div>
    </div>
 </div>
  </div>

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
             </div>
            </div>
         </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
                </div>