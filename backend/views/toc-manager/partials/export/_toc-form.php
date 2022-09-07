<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentTocForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
            <?=
            yii\bootstrap\Html::dropDownList('academic_year_code', NULL, \common\models\AcademicYear::getAcademicYearDropdown([
                        'disallowStatus' => true,
                        'isAllowFilter' => 1
                    ]), [
                'class' => 'chzn-select',
                'required' => TRUE,
                'prompt' => 'Select Academic Year'
            ]);
            ?>
        
            <?php
            $params = [];
            if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
                $params['inStreamCode'] = [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE];
            }

            if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
                $params['inStreamCode'] = [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE];
            }
            ?>
            <?=
            yii\bootstrap\Html::dropDownList('block_code', NULL, common\models\Block::getBlockStreamDropdown($params), [
                'class' => 'chzn-select',
                'required' => TRUE
            ]);
            ?>
        
            <?=
            yii\bootstrap\Html::textInput('from_date', '', [
                'autofocus' => false,
                'class' => 'c9n-ippt start__date',
                'placeholder' => 'From Date',
            ]);
            ?>
        
            <?=
            yii\bootstrap\Html::textInput('to_date', '', [
                'autofocus' => false,
                'class' => 'c9n-ippt end__date',
                'placeholder' => 'To Date',
            ]);
            ?>
        
    <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
        
                <?=
                yii\bootstrap\Html::dropDownList('regional_code', NULL, common\models\Regional::getRegionalCenterDropdown(), [
                    'prompt' => 'Select Regional Center',
                    'class' => 'chzn-select',
                ]);
                ?>
            
    <?php endif; ?>
</div>


                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

            
<?php \yii\bootstrap\ActiveForm::end(); ?>