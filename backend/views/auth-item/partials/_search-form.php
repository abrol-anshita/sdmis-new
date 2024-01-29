<?php

use common\models\Role;
use common\models\University;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;

$searchParams = Yii::$app->request->queryParams;
$showSearchCls = (isset($searchParams['GroupSearch']) && !empty($searchParams['GroupSearch'])) ? "" : "hide";

?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls?>">
    <?php
    $form = ActiveForm::begin([
        'id' => 'permissionSearch',
        'method' => 'GET',
        'action' => Url::toRoute(['/admin/permission/index']),
        'options' => [
            'class' => 'widget__wrapper-searchFilter',
            'autocomplete' => 'off'
        ],
    ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    <div class="form-grider design1">
            <div class="cop-form--container">
                <?=
                    $form->field($model, 'name', [
                        'labelOptions' => ['class' => 'sr-only']
                        ])->textInput([
                        'autofocus' => true,
                        'maxlength' => true,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Search'
                    ])->label(true)
                ?>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['/admin/permission/index']) ?>"  class = 'btn btn-dark  adm-u-pad15_22 mb-1'>Reset</a>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>