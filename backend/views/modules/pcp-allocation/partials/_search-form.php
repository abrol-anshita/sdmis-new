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
?>
<div class="filters-wrapper" <?= (isset($searchParams['PcpAllocationSearch']) && !empty($searchParams['PcpAllocationSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
    <?php if(Yii::$app->user->hasAdminRole()): ?>
        <li>
            <?=
                $form->field($model, 'state', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                State::getStateDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'regional_center_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select regional', 'prompt' => 'Select Regional Centre']
                )->label(FALSE);
            ?>
        </li>
       
    <?php endif; ?>
         <li>
            <?=
                $form->field($model, 'district', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                District::getDistrictDropdown(), ['class' => 'chzn-select district', 'prompt' => 'Select District']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'code')->textInput([
                    'placeholder' => 'AI Code'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'placeholder' => 'Centre Name'
                ])->label(FALSE)
            ?>
        </li>
         <li>
            <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([1 => 'Active',0 => 'Inactive'], ['class' => 'chosen-select', 'prompt' => 'Status']
                )->label(False)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
        <?= \yii\helpers\Html::a("<span class='button grey small'><span class='title'>Auto Allocate</span></span>",
         'javascript:;', ['class' => 'autoAllocate', 'title' => 'Pending', 'data-url' => yii\helpers\Url::toRoute(['/modules/pcp-allocation/auto-allocate'])]);
             ?>
        </li>
         <li class="action-button">
        <?= \yii\helpers\Html::a("<span class='button grey small'><span class='title'>Update Student Centre</span></span>",
         'javascript:;', ['class' => 'updateStudentCentre', 'title' => 'Pending', 'data-url' => yii\helpers\Url::toRoute(['/modules/pcp-allocation/update-student'])]);
             ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>