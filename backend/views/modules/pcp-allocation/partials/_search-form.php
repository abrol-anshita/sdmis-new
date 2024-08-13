<?php

use common\models\location\District;
use common\models\location\State;
use common\models\Regional;

$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'PcpAllocationForm',
    'action' => \yii\helpers\Url::toRoute(['modules/pcp-allocation/index']),
    'method' => 'GET',
]);
$this->registerJs("PcpAllocationController.createUpdate()");
$this->registerJs("PcpAllocationController.locationUpdate()");

$showSearchCls = (isset($searchParams['PcpAllocationSearch']) && array_filter($searchParams['PcpAllocationSearch'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?> ">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <?php if(Yii::$app->user->hasAdminRole()): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'state', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    State::getStateDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                    )->label(FALSE);
                        ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'regional_center_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select regional', 'prompt' => 'Select Regional Centre']
                )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
         <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'academic_year_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\AcademicYear::getAcademicYearsForFilter(), ['class' => 'chzn-select ', 'prompt' => 'Select Academic Year']
                )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
         <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'block_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\Block::getBlockStreamDropdown(['streamCode' => \common\models\Stream::STREAM_1CODE]), ['class' => 'chzn-select ', 'prompt' => 'Select Block']
                )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'district', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    District::getDistrictDropdown(), ['class' => 'chzn-select district', 'prompt' => 'Select District']
                    )->label(FALSE);
                  ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                        $form->field($model, 'code')->textInput([
                            'placeholder' => 'AI Code',
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'maxlength' => true,
                        ])->label(FALSE)
                   ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'name')->textInput([
                        'placeholder' => 'Centre Name',
                        'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'maxlength' => true,
                    ])->label(FALSE)
                  ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'is_active', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([1 => 'Active',0 => 'Inactive'], ['class' => 'chzn-select', 'prompt' => 'Status']
                    )->label(False)
                ?>
                </div>
            </div>
        </div>
        

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
             
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <?= \yii\helpers\Html::a("<span class='btn btn-dark  adm-u-pad15_22 mb-1'><span class='title'>Auto Allocate</span></span>",
            'javascript:;', ['class' => 'autoAllocate', 'title' => 'Pending', 'data-url' => yii\helpers\Url::toRoute(['/modules/pcp-allocation/auto-allocate'])]);
                ?>
        
                <?= \yii\helpers\Html::a("<span class='btn theme-button adm-u-pad15_22 text-light'><span class='title'>Update Student Centre</span></span>",
                'javascript:;', ['class' => 'updateStudentCentre', 'title' => 'Pending', 'data-url' => yii\helpers\Url::toRoute(['/modules/pcp-allocation/update-student'])]);
                ?>
             </div>
        </div>

     </div>  
</div>


<?php \yii\bootstrap\ActiveForm::end(); ?>