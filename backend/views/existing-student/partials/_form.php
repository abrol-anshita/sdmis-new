<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

?>
<?php
$form = ActiveForm::begin([
            'id' => 'existingStudentForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ENROL_N')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ENROL_N',
            'readOnly' => 'readOnly'
        ])->label('ENROL_N');
        ?>
    </div>  
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'REGION')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'REGION'
        ])->label('REGION');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'AINO_N')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'AINO_N'
        ])->label('AINO_N');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'NAME')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'NAME'
        ])->label('NAME');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'FNAME')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'FNAME'
        ])->label('FNAME');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'MNAME')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'MNAME'
        ])->label('MNAME');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'GNAME')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'GNAME'
        ])->label('GNAME');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'STRM')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'STRM'
        ])->label('STRM');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'YEAR')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'YEAR'
        ])->label('YEAR');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'BDATE')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'BDATE'
        ])->label('BDATE');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'SEX')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'SEX'
        ])->label('SEX');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'YR_PASS_X')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'YR_PASS_X'
        ])->label('YR_PASS_X');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ADD1')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ADD1'
        ])->label('ADD1');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ADD2')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ADD2'
        ])->label('ADD2');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ADD3')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ADD3'
        ])->label('ADD3');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'DISTT')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'DISTT'
        ])->label('DISTT');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'STATE')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'STATE'
        ])->label('STATE');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'PIN')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'PIN'
        ])->label('PIN');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'COURSE')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'COURSE'
        ])->label('COURSE');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'MEDIUM')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'MEDIUM'
        ])->label('MEDIUM');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'SUBJECT1')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'SUBJECT1'
        ])->label('SUBJECT1');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'SUBJECT2')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'SUBJECT2'
        ])->label('SUBJECT2');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'SUBJECT3')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'SUBJECT3'
        ])->label('SUBJECT3');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'SUBJECT4')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'SUBJECT4'
        ])->label('SUBJECT4');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'SUBJECT5')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'SUBJECT5'
        ])->label('SUBJECT5');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ADDSUB1')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ADDSUB1'
        ])->label('ADDSUB1');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ADDSUB2')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ADDSUB2'
        ])->label('ADDSUB2');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'EXT_STAT_1')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'EXT_STAT_1'
        ])->label('EXT_STAT_1');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'EXT_STAT_2')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'EXT_STAT_2'
        ])->label('EXT_STAT_2');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'EXT_STAT_3')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'EXT_STAT_3'
        ])->label('EXT_STAT_3');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'EXT_STAT_4')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'EXT_STAT_4'
        ])->label('EXT_STAT_4');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'EXT_STAT_5')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'EXT_STAT_5'
        ])->label('EXT_STAT_5');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'EXT_STAT_6')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'EXT_STAT_6'
        ])->label('EXT_STAT_6');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'EXT_STAT_7')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'EXT_STAT_7'
        ])->label('EXT_STAT_7');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ENROL')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ENROL'
        ])->label('ENROL');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'TOT_RES')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'TOT_RES'
        ])->label('TOT_RES');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'PREX')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'PREX'
        ])->label('PREX');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ODESValidUpto')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ODESValidUpto'
        ])->label('ODESValidUpto');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ExamValidUpto')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'ExamValidUpto'
        ])->label('ExamValidUpto');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'STCODE')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'State Code'
        ])->label('State Code');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'DTCODE')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'District Code'
        ])->label('District Code');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['existing-student/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
