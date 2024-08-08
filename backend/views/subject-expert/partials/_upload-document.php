<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\SubjectExpert;
use common\models\Course;
use common\models\SubjectExpertDocument;

$documents = [];
if ($model->id > 0) {    
    $DocModel = common\models\SubjectExpertDocument::findBySubjectExpertId($model->id, [
                'selectCols' => [
                    'subject_expert_document.*', 'media.cdn_path', 'media.filename'
                ],
                'joinMedia' => 'innerJoin',
                'resultCount' => common\models\caching\ModelCache::RETURN_ALL
    ]);
    if (!empty($DocModel)) {
        foreach ($DocModel as $doc) {
            $documents[$doc['type']]['url'] = Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']);
            $documents[$doc['type']]['name'] = $doc['filename'];
        }

    }
}

$disbled = !empty($model->guid) ? true : false;

$form = ActiveForm::begin([
            'id' => 'userForm',
            'action' => Url::toRoute(['subject-expert/upload-document', 'guid' => $model->guid]),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= Html::activeHiddenInput($model, 'id') ?>
<?= Html::activeHiddenInput($model, 'guid') ?>
<div class="adm-c-readOnly__screen design1">
   <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
         <div class="adm-c-sectionHeader__label">
            <div class="adm-c-sectionHeader__label__title fs16__medium">Upload Documents</div>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-4 mt-3">
         <?= 
            $form->field($model, "profile_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
            ->label("<p class='mb-0' aria-hidden='true'>Upload Profile Photo</p>");
            ?>
         <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius4">
            <div class="form-grider cop-form design1">
               <div class="cop-form--container">
                  <div class="cop-form__uploader design2 design2--auto">
                     <a target="_blank" rel="noopener noreferrer" type="button" href="<?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['url']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['url'] : "javascript:;" ?>"  class="trash"><i class="icon fa fa-eye"></i></a>
                     <div class="cop-form__uploader--placeholder">
                        <?php if(!empty($documents[SubjectExpertDocument::TYPE_PHOTO]['url'])): ?>
                        <img width="100%" src="<?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['url']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['url'] : "javascript:;" ?>">
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <div class="text mt-2"><a target="_blank" rel="noopener noreferrer"  href="<?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['url']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['url'] : "javascript:;" ?>"><?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['name']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['name'] : "" ?></a></div>
            </div>
         </div>
      </div>
      <div class="col-md-4 mt-3">
         <?= 
            $form->field($model, "aadhaar_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
                ->label("<p class='mb-0' aria-hidden='true'>Upload Aadhaar Photo</p>");
            ?>
         <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius4">
            <div class="form-grider cop-form design1">
               <div class="cop-form--container">
                  <div class="cop-form__uploader design2 design2--auto">
                     <a target="_blank" rel="noopener noreferrer" type="button" href="<?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['url']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['url'] : "javascript:;" ?>"  class="trash"><i class="icon fa fa-eye"></i></a>
                     <div class="cop-form__uploader--placeholder">
                        <?php if(!empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['url'])): ?>
                        <img width="100%" src="<?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['url']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['url'] : "javascript:;" ?>">
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <div class="text mt-2"><a target="_blank" rel="noopener noreferrer" href="<?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['url']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['url'] : "javascript:;"?>">  <?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['name']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['name'] : "" ?></a></div>
            </div>
         </div>
      </div>
      <div class="col-md-4 mt-3">
         <?= 
            $form->field($model, "document_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
                ->label("<p class='mb-0' aria-hidden='true'>Highest Qualification Document</p>");
            ?>
         <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius4">
            <div class="form-grider cop-form design1">
               <div class="cop-form--container">
                  <div class="cop-form__uploader design2 design2--auto">
                     <a target="_blank" rel="noopener noreferrer" type="button" href="<?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['url'] : "javascript:;" ?>"   class="trash"><i class="icon fa fa-eye"></i></a>
                     <div class="cop-form__uploader--placeholder">
                        <?php if(!empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['url'])): ?>
                        <img width="100%" src="<?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['url'] : "javascript:;" ?>">
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <div class="text mt-2"><a target="_blank" rel="noopener noreferrer" href="<?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['url'] : "javascript:;" ?>">  <?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['name'] : "" ?></a></div>
            </div>
         </div>
      </div>
      <div class="col-md-4 mt-3">
         <?= 
            $form->field($model, "employment_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
                ->label("<p class='mb-0' aria-hidden='true'>Employment Certificate / Experience Certificate</p>");
            ?>
         <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius4">
            <div class="form-grider cop-form design1">
               <div class="cop-form--container">
                  <div class="cop-form__uploader design2 design2--auto">
                     <a target="_blank" rel="noopener noreferrer" type="button" href="<?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url'] : "javascript:;" ?>" class="trash"><i class="icon fa fa-eye"></i></a>
                     <div class="cop-form__uploader--placeholder">
                        <?php if(!empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url'])): ?>
                        <img width="100%" src="<?=$documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url']?>">
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <div class="text mt-2"><a target="_blank" rel="noopener noreferrer" href="<?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url'] : "javascript:;" ?> ">  <?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name'] : "" ?></a></div>
            </div>
         </div>
      </div>
   </div>
</div>
<hr/>
<div class="row">
   <div class="col-md-12 col-xs-12">
      <div class="form-group">
         <div class="grouping equal-button grouping__leftAligned">
            <a href="<?= Url::toRoute(['other-details', 'guid' => $model->guid]) ?>" class="btn theme-button adm-u-pad15_22 text-light mb-1">Back</a> 
            <?= Html::submitButton('Next', ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1 pull-right', 'name' => 'button']) ?>                
         </div>
      </div>
   </div>
</div>
<?php ActiveForm::end(); ?>
<style>
   .chosen-container {
   width: 100% !important;
   }
</style>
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