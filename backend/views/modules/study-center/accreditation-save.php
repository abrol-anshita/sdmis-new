<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$this->title =  "Accreditation Form";
$this->registerJs('ExaminerController.upload()');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'studyCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="row">
                        
                        <div class="col-md-6 col-xs-6">
                            <?=
                            $form->field($model, 'accreditation_date')->textInput([
                                'autofocus' => false,
                                'data-date-end-date'=> "0d",
                                'class' => 'c9n-ippt selectdatePicker',
                                'placeholder' => 'Accreditation Date'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <?=
                                $form->field($model, 'file', [
                                    'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload Image/Pdf file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
                                {input}</span></label></div>\n{error}",
                                ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
                            ?>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <div class="grouping equal-button grouping__leftAligned">
                                    <?= Html::submitButton('Save' , ['class' => 'button blue small', 'name' => 'button']) ?>
                                    <a href="<?= Url::toRoute(['/modules/study-center/accreditation-save']) ?>" class="button grey small">Cancel</a>            
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </section>
            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>