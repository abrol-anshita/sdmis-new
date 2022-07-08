<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentSecrecyForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <div class="form-grider cop-form design1 field-coursemedium-course_code required">
    <div class="head-wrapper">
        <div class="head-wrapper__title label-required">
            <label class="head-wrapper__title-label fs14__medium" for="coursemedium-course_code">Course</label>
        </div></div>
    </div>
   
            <?=
            yii\bootstrap\Html::textInput('from_date', '', [
                'autofocus' => false,
                'class' => 'c9n-ippt start__date',
                'placeholder' => 'From Date',
                'required' => TRUE
            ]);
            ?>
     
            <?=
            yii\bootstrap\Html::textInput('to_date', '', [
                'autofocus' => false,
                'class' => 'c9n-ippt end__date',
                'placeholder' => 'To Date',
                'required' => TRUE
            ]);
            ?>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>