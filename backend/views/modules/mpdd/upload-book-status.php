<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use yii\helpers\Url;
   
  
$this->title = ' Upload Book Status CSV';


$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
   <?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
   <div class="adm-c-alert__customized">
      <?= $this->render('/layouts/partials/flash-message.php') ?>  
   </div>
   <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder">
      <div class="adm-basicBlock white adm-u-pad20_25">
         <div class="fade active show">
<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'UploadBookStatusForm',
    'action' => Url::toRoute(['/modules/mpdd/upload-book-status']),
    'method' => 'POST',
    'options' => [
        'class' => '',
        'autocomplete' => 'off'
    ],
]);

$this->registerJS('CommonStudentController.addressExport();');
?>

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
       <?=
            $form->field($model, 'csv_file', [
                'template' => "{label}\n <div class='form-group cog-select'>
                                <div class='cop-form--container'><div class='cop-form__uploader design2 design2--auto'id='supportDocument'><span class='cop-form__uploader--btn'><i class='fa fa-arrow-up' ></i></span><p class='cop-form__uploader--text'><span>Upload CSV only</span></p> {input} \n{error}</div></div> </div> \n{hint}",
                'options' => ['class' => 'adm-c-sectionHeader__label__title fs16__medium'],
                'labelOptions' => ['class' => 'head-wrapper ']])
            ->fileInput(['class' => 'd-none upload',])
            
            ->label('Upload CSV (Click Here To Upload)');
      ?>
    </div>
    <div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Upload', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3 pull-left', 'name' => 'submit', 'value' => 'csvFormat', 'onclick' => 'this.form.submitted=this.value']) ?>
            </div>
            <div class="grouping equal-button grouping__leftAligned">
                <a style="color:white" href="<?=Url::toRoute(['/modules/mpdd/export-csv'])?>" type="submit" class="btn btn-primary adm-u-pad10_30 theme-button mb-3 pull-right" name="submit" value="export">Download CSV Format</a>
            </div>
        </div>
    </div>
</div>
      
      
<?php \yii\bootstrap\ActiveForm::end(); ?>
         </div>
      </div>
   </div>
</div>