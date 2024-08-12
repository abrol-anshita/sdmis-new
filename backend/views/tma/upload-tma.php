<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Permission;
use yii\widgets\Pjax;
use yii\bootstrap\ActiveForm;

$this->title = 'Tma Upload';
$this->registerJs('ExaminerController.summary()');

$this->params['breadcrumb'][] = ['label' => 'Dashboard / TMA Upload', 'url' => Url::toRoute(['tma/upload-tma'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
?>

<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
        </div>
    <!--Page content start-->
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_course-form.php') ?>
            </div>
            <?php
                $form = ActiveForm::begin([
                    'id' => 'AwardSheetForm',
                    'action' => Url::toRoute(['tma/upload-tma']),
                    'options' => [
                        'class' => 'widget__wrapper-searchFilter form',
                        'autocomplete' => 'off',
                        'enctype' => 'multipart/form-data'
                    ],
                ]);
            ?>
            
            <div class="o-pagecontent__body o-pagecontent__body--whitebg">
                <div class="c-table__structure hover--table scrollable c-table__structure-lg c-table__structure-md c-table__structure-sm c-table__structure-xs">
                <?php if(!empty($course)): ?>
                    <div class="c-accordion c-accordion--withicon c-accordion--titlebg c-accordion--titlebg-danger" id="accordion2">
                        <?php if(!empty($languageSubjects)): ?>
                            <?php foreach ($languageSubjects as $tmaPaperId => $name): 
                                $subjectModal = \common\models\Subject::findByCode($tmaPaperId);
                                $languageSubjectMedium = $subjectModal['medium_code'];
                                ?>
                                <div class="c-accordion__panel">
                                    <div class="c-accordion__panel-header" id="heading-1">
                                        <a role="button" data-toggle="collapse" href="#collapse-4" aria-expanded="true" aria-controls="collapse-1"> <?= ucfirst($name) ?> </a> 
                                    </div>
                                    <div id="collapse-4" class="collapse show" data-parent="#accordion2" aria-labelledby="heading-1">
                                        <div class="c-accordion__panelbody"> 
                                            
                                            <div class="row">
                                                <div class="col-sm-12 col-md-6 col-lg-4 mb-3 ">
                                                    <?= 
                                                        $form->field($model, "file[$tmaPaperId][$languageSubjectMedium]", [
                                                            'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                                                                    {input} \n
                                                                    </div></div>\n{error}\n{hint}",
                                                            ])
                                                            ->fileInput(['class' => ' file-upload-field'])
                                                        ->label("<p class='mb-0' aria-hidden='true'>Upload In $name</p>");
                                                    ?>
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 mb-3 ">
                                                    <?= 
                                                        $form->field($model, "weightage_marks[$tmaPaperId]", [
                                                            'options' => ['class' => 'form-grider cop-form design1'],
                                                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                                            'errorOptions' => ['class' => ' cop-form--help-block'],
                                                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                                                        ])->textInput([
                                                            'type' => 'number',
                                                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                                            'autocomplete' => 'off',
                                                            'placeholder' => 'Weightage Marks',
                                                            'maxlength' => true,
                                                        ])->label('Weightage Marks');
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if(!empty($mediumSubjects)): ?>
                            <?php foreach ($mediumSubjects as $tmaPaperId => $name): ?>
                                <div class="c-accordion__panel">
                                    <div class="c-accordion__panel-header" id="heading-1">
                                        <a role="button" data-toggle="collapse" href="#collapse-4" aria-expanded="true" aria-controls="collapse-1"> <?= ucfirst($name) ?> </a> 
                                    </div>
                                    <div id="collapse-4" class="collapse show" data-parent="#accordion2" aria-labelledby="heading-1">
                                        <div class="c-accordion__panelbody"> 
                                            
                                            <div class="row">
                                                <div class="col-sm-12 col-md-6 col-lg-4 mb-3 ">
                                                    <?= 
                                                        $form->field($model, "weightage_marks[$tmaPaperId]", [
                                                            'options' => ['class' => 'form-grider cop-form design1'],
                                                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                                            'errorOptions' => ['class' => ' cop-form--help-block'],
                                                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                                                        ])->textInput([
                                                            'type' => 'number',
                                                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                                            'autocomplete' => 'off',
                                                            'placeholder' => 'Weightage Marks',
                                                            'maxlength' => true,
                                                        ])->label('Weightage Marks');
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                            
                                                <?php foreach($mediums as $code => $name) :?>
                                                    <div class="col-sm-12 col-md-6 col-lg-4 mb-3 ">
                                                        <?= 
                                                            $form->field($model, "file[$tmaPaperId][$code]", [
                                                                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                                                                        {input} \n
                                                                        </div></div>\n{error}\n{hint}",
                                                                ])
                                                                ->fileInput(['class' => ' file-upload-field'])
                                                            ->label("<p class='mb-0' aria-hidden='true'>Upload In $name</p>");
                                                        ?>
                                                        <?= yii\bootstrap\Html::hiddenInput("medium[$tmaPaperId]", $code); ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <div class="grouping equal-button grouping__leftAligned">
                                    
                                    <button type="submit" class="button blue small">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php  ActiveForm::end(); ?>
            <!--Page content end-->
            <div class="clearfix"></div>
        </div>
    </section>
</div>

<style>
    .fileuploadsection {
  position: relative;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  -webkit-box-align: center;
  -moz-box-align: center;
  box-align: center;
  -webkit-align-items: center;
  -moz-align-items: center;
  -ms-align-items: center;
  -o-align-items: center;
  align-items: center;
  -ms-flex-align: center;
  display: -webkit-box;
  display: -moz-box;
  display: box;
  display: -webkit-flex;
  display: -moz-flex;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-pack: center;
  -moz-box-pack: center;
  box-pack: center;
  -webkit-justify-content: center;
  -moz-justify-content: center;
  -ms-justify-content: center;
  -o-justify-content: center;
  justify-content: center;
  -ms-flex-pack: center;
  background-color: #e1e1e1;
  /* background-image: -webkit-linear-gradient(bottom left, #bf7a6b 0%, #e6d8a7 100%);
  background-image: linear-gradient(to top right,#bf7a6b 0%, #e6d8a7 100%); */
}

.form {
  width: 100%;
}

.file-upload-wrapper {
  position: relative;
  width: 100%;
  height: 40px;
}
.file-upload-wrapper:after {
  content: attr(data-text);
  font-size: 11px;
  position: absolute;
  top: 0;
  left: 0;
  /* background: #fff; */
  padding: 10px 15px;
  display: block;
  width: calc(100% - 40px);
  pointer-events: none;
  z-index: 20;
  height: 40px;
  line-height: 40px;
  color: #999;
  border-radius: 5px 10px 10px 5px;
  font-weight: 300;
}
.file-upload-wrapper:before {
  content: "Upload";
  position: absolute;
  top: 0;
  right: 0;
  display: inline-block;
  height: 40px;
  background: #962d22;
  color: #fff;
  font-weight: 700;
  z-index: 25;
  font-size: 16px;
  line-height: 40px;
  padding: 0 15px;
  text-transform: uppercase;
  pointer-events: none;
  /* border-radius: 0 5px 5px 0; */
}
.file-upload-wrapper:hover:before {
  background: #962d22;
}
.file-upload-wrapper input {
  opacity: 0;
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  z-index: 99;
  height: 40px;
  margin: 0;
  padding: 0;
  display: block;
  cursor: pointer;
  width: 100%;
}
.file-upload-input {
    width: calc(100% - 120px);
    color: #333;
    font-size: 16px;
    padding: 11px 17px;
    border: none;
    background-color: #e1e1e1;
    -moz-transition: all .2s ease-in;
    -o-transition: all .2s ease-in;
    -webkit-transition: all .2s ease-in;
    transition: all .2s ease-in;
    float: left;
}
p {
    font-size: 15px;
    line-height: 1.4rem;
    margin-bottom: 15px;
    color: #000;
}
.c-accordion__panel{margin-bottom:0.5rem}.c-accordion__panel-header a{position:relative;display:block;padding:0.75rem 0.5rem;font-size:1.100rem;line-height:1.05rem;font-weight:500;border-bottom:1px #e0e0e0 solid}.c-accordion__panel-header a:after{font-family:"FontAwesome";position:absolute;right:8px}.c-accordion__panel-header a:hover{text-decoration:none}.c-accordion__panelbody{padding:0.75rem 0.5rem}.c-accordion--withicon .c-accordion__panel-header a:after{content:""}.c-accordion--withicon .c-accordion__panel-header a[aria-expanded=true]:after{content:""}.c-accordion--withplusicon .c-accordion__panel-header a:after{content:""}.c-accordion--withplusicon .c-accordion__panel-header a[aria-expanded=true]:after{content:""}.c-accordion--titlebg-primary .c-accordion__panel-header a{border:none;background:#4099ff;color:#fff}.c-accordion--titlebg-primary .c-accordion__panel-header a:hover{background:#1783ff}.c-accordion--titlebg-primary .c-accordion__panel-header a:active{background:#0059c0}.c-accordion--titlebg-primary .c-accordion__panel-header a:focus{background:#0059c0}.c-accordion--titlebg-primary .c-accordion__panelbody{border:1px #4099ff solid}.c-accordion--titlebg-success .c-accordion__panel-header a{border:none;background:#2ed8b6;color:#fff}.c-accordion--titlebg-success .c-accordion__panel-header a:hover{background:#23ba9c}.c-accordion--titlebg-success .c-accordion__panel-header a:active{background:#15715f}.c-accordion--titlebg-success .c-accordion__panel-header a:focus{background:#15715f}.c-accordion--titlebg-success .c-accordion__panelbody{border:1px #2ed8b6 solid}.c-accordion--titlebg-info .c-accordion__panel-header a{border:none;background:#00bcd4;color:#fff}.c-accordion--titlebg-info .c-accordion__panel-header a:hover{background:#0098ab}.c-accordion--titlebg-info .c-accordion__panel-header a:active{background:#004b55}.c-accordion--titlebg-info .c-accordion__panel-header a:focus{background:#004b55}.c-accordion--titlebg-info .c-accordion__panelbody{border:1px #00bcd4 solid}.c-accordion--titlebg-warning .c-accordion__panel-header a{border:none;background:#ffb64d;color:#fff}.c-accordion--titlebg-warning .c-accordion__panel-header a:hover{background:#ffa524}.c-accordion--titlebg-warning .c-accordion__panel-header a:active{background:#cd7900}.c-accordion--titlebg-warning .c-accordion__panel-header a:focus{background:#cd7900}.c-accordion--titlebg-warning .c-accordion__panelbody{border:1px #ffb64d solid}.c-accordion--titlebg-danger .c-accordion__panel-header a{border:none;background:#ff5370;color:#fff}.c-accordion--titlebg-danger .c-accordion__panel-header a:hover{background:#ff2a4e}.c-accordion--titlebg-danger .c-accordion__panel-header a:active{background:#d30023}.c-accordion--titlebg-danger .c-accordion__panel-header a:focus{background:#d30023}.c-accordion--titlebg-danger .c-accordion__panelbody{border:1px #ff5370 solid}.c-accordion--titlebg-inverse .c-accordion__panel-header a{border:none;background:#37474f;color:#fff}.c-accordion--titlebg-inverse .c-accordion__panel-header a:hover{background:#263137}.c-accordion--titlebg-inverse .c-accordion__panel-header a:active{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panel-header a:focus{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panelbody{border:1px #37474f solid}.c-accordion--titlebg-inverse .c-accordion__panel-header a{border:none;background:#37474f;color:#fff}.c-accordion--titlebg-inverse .c-accordion__panel-header a:hover{background:#263137}.c-accordion--titlebg-inverse .c-accordion__panel-header a:active{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panel-header a:focus{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panelbody{border:1px #37474f solid}.c-accordion--titlebg-themeblue .c-accordion__panel-header a{border:none;background:#315efb;color:#fff}.c-accordion--titlebg-themeblue .c-accordion__panel-header a:hover{background:#093ffa}.c-accordion--titlebg-themeblue .c-accordion__panel-header a:active{background:#0328a9}.c-accordion--titlebg-themeblue .c-accordion__panel-header a:focus{background:#0328a9}.c-accordion--titlebg-themeblue .c-accordion__panelbody{border:1px #315efb solid}.c-accordion--titlebg-themegrey .c-accordion__panel-header a{border:none;background:#757575;color:#fff}.c-accordion--titlebg-themegrey .c-accordion__panel-header a:hover{background:#616161}.c-accordion--titlebg-themegrey .c-accordion__panel-header a:active{background:#353535}.c-accordion--titlebg-themegrey .c-accordion__panel-header a:focus{background:#353535}.c-accordion--titlebg-themegrey .c-accordion__panelbody{border:1px #757575 solid}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a{border:none;background:#7a8198;color:#fff}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a:hover{background:#666d83}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a:active{background:#404453}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a:focus{background:#404453}.c-accordion--titlebg-themelightgrey .c-accordion__panelbody{border:1px #7a8198 solid}
</style>

