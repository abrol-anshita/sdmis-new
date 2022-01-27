<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'tmaMarksForm',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);
if(Yii::$app->user->hasSubjectExpertRole()){
    $readonly = false;
}else{
    $readonly = true;
}
?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?php 
            $cdnPath = !empty($model->tmaMedia->cdn_path) ? $model->tmaMedia->cdn_path : '';
        
        ?>
        <object data="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>#toolbar=0" type="application/pdf"  width="100%" height="700">
            alt : <a href="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>">tma.pdf</a>
        </object>
    </div>
</div>
<hr>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_q1_mark')->textInput([
            'type' => 'number',
            
            'readonly' => $readonly,
            'class' => 'c9n-ippt',
            'placeholder' => 'Tma Question 1'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'tma_q2_mark')->textInput([
                'type' => 'number',
                
                'readonly' => $readonly,
                'class' => 'c9n-ippt',
                'placeholder' => 'Tma Question 2'
            ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'tma_q3_mark')->textInput([
                'type' => 'number',
                
                'readonly' => $readonly,
                'class' => 'c9n-ippt',
                'placeholder' => 'Tma Question 3'
            ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_q4_mark')->textInput([
            
            'readonly' => $readonly,
            'class' => 'c9n-ippt',
            'placeholder' => 'Tma Question 4'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'tma_q5_mark')->textInput([
                'type' => 'number',
                
                'readonly' => $readonly,
                'class' => 'c9n-ippt',
                'placeholder' => 'Tma Question 5'
            ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'tma_q6_mark')->textInput([
                'type' => 'number',
                
                'readonly' => $readonly,
                'class' => 'c9n-ippt',
                'placeholder' => 'Tma Question 6'
            ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'tma_marks')->textInput([
                
                'readonly' => $readonly,
                'class' => 'c9n-ippt',
                'placeholder' => 'Tma Total Marks',
            ])->label("Tma Total Marks");
        ?>
    </div>
    
    
</div>
<?php if(Yii::$app->user->hasSubjectExpertRole()) : ?>
    <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="form-group">
                <div class="grouping equal-button grouping__leftAligned">
                    <?= Html::submitButton('Submit', ['class' => 'button blue small', 'name' => 'button']) ?>
                    
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php ActiveForm::end(); ?>