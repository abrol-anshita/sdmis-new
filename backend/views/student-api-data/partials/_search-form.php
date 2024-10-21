<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'LogStudentProfileSearchForm',
    'action' => \yii\helpers\Url::toRoute(['student-api-data/index']),
    'method' => 'GET',
]);
$showSearchCls = (isset($searchParams['LogStudentProfileSearch']) && array_filter($searchParams['LogStudentProfileSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <?php if (Yii::$app->user->hasAdminRole()) : ?>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                        $form->field($model, 'source_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                            ->dropDownList(
                                common\models\LogStudentProfile::sourceTypesList(),
                                ['class' => 'chzn-select', 'prompt' => 'Select Source']
                            )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
       
        <!-- <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?= ''
                    // $form->field($model, 'status', [
                    //     'template' => "{label}\n{input}\n{hint}\n{error}",
                    // ])
                    //     ->dropDownList(
                    //         common\models\LogStudentProfile::getDataStatus(),
                    //         ['class' => 'chzn-select', 'prompt' => 'Select Status']
                    //     )->label(FALSE);
                    // ?>
                </div>
            </div>
        </div> -->

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="<?= yii\helpers\Url::toRoute(['student-api-data/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
                <!-- <a href="<?= '' // yii\helpers\Url::toRoute(['student-api-data/export']) ?>" class="btn theme-button adm-u-pad15_22 text-light mb-1">Export</a> -->
            </div>

        </div>

    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>

</div>