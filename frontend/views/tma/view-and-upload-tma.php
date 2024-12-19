<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

$this->registerJs('TmaController.createUpdate()');
$media = null;
$filename = '';
if(!empty($model->tma_media_id)){
  $media = \common\models\Media::findById($model->tma_media_id,['resultFormat' => 'object']);
  $filename = $media->filename;
}
//  print_r($model);
//  die;
?>
<?= $this->render('/layouts/partials/flash-message.php') ?>
<div class="student-dashboard">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="student-dashboard__content mb-4">
          <div class="col-lg-12 pt-4 pb-4">
            <div class="tma-wrapper">
              <div class="tma-wrapper__contentsection js-tmaSubjectSection">
                <h2 class="tma-wrapper__contentsection-head">View and Upload TMA</h2>
                <h3 class="tma-wrapper__contentsection-subhead mb-0"><?= $tmaPapers[0]->subjectCode->name ?> TMA</h3>
                <p class="text">Due Date - <?= date('d-M-Y', strtotime($tmaDueDate)) ?></p>

                <h3 class="tma-wrapper__contentsection-subhead">Instructions</h3>
                <ul class="steplist">

                  <li class="item"><span>Step 1</span> - Uploading of TMA will be available only as per the TMA uploading schedule mentioned by NIOS for each session.</li>
                  <li class="item"><span>Step 2</span> - Submitting/Uploading TMA is applicable only for the learners/students of Stream 1</li>
                  <li class="item"><span>Step 3</span> - TMA(s) can be uploaded only for the subject for which the learner/student is registered in NIOS. TMA(s) of subjects selected for Transfer of Credit (ToC) can’t be uploaded.</li>
                  <li class="item"><span>Step 4</span> - Once the due date for submitting/uploading TMA is over, Learner/student will be able to upload the TMA only after paying the TMA late fee online through the Student Portal. </li>
                  <li class="item"><span>Step 5</span> - Before uploading the TMA, please ensure that the correct TMA is selected for upload. TMA once submitted cannot be submitted/uploaded again. </li>
                  <li class="item"><span>Step 6</span> - TMA status can be seen from the TMA Status on TMA Tile on the Student Dashboard </li>
                  <li class="item"><span>Step 7</span> - There are four steps in the process of uploading the TMA(s): </li>
                  <li class="item"><span>Step-I</span> - Download TMA(s)1</li>
                  <li class="item"><span>Step-II</span> - Prepare hand written TMA(s) with marking each page with page number</li>
                  <li class="item"><span>Step-III</span> - Scan the hand written TMA(s) into .PDF for each subject separately </li>
                  <li class="item"><span>Step-IV</span> - Upload the TMA(s) saved into .PDF file</li>
                  
              </ul>
              <p class="text">
                <strong>(Note: Each online activity of the learner/student will be tracked and monitored on the portal starting from login till logout IP address and system environment of the device/laptop/computer/mobile IMEI will be monitored for security reasons and for further analysis to improve the system.)</strong>
              </p>
              <p class="text">
                <strong>(Note: You can re-upload your TMA Once only within the 7 days from your uploaded date.)</strong>
              </p>

                </ul>
                

                <div class="row" style="margin-top:50px;">
                    <div class="col-lg-4">
                    
                      
                    </div>

                </div>

                <div class="tma-wrapper__downloadsection">
                  <div class="tma-wrapper__downloadsection-section download">
                    <div class="row" style="margin-bottom:50px;">
                      <div class="col-lg-6">
                        <div class="is__form__label is__form__label__required">
                          <div class="is__form__label--title">Select Medium </div>
                        </div>
                        <div class="chsn-noSearch">
                          <div class="cop-form--container">
                            <div class="dropdowns-customized chosen fs14__regular">
                              <select name="mediumCode" data-placeholder="Choose medium" class="chzn-search chznSearchSingle medium-code">
                              <?php
                              foreach ($tmaPapers as $key => $medium) :
                                $codeKey = !empty($medium->medium_code) ?  $medium->medium_code : NULL ;
                                ?>
                                <option value="<?= $codeKey ?>"><?php echo !empty($medium->mediumCode) ? $medium->mediumCode->name : $medium->subjectCode->name ; ?></option>
                              <?php endforeach; ?>  
                              </select>
                            </div>
                            
                          </div>
                        </div>
                      </div>

                    </div>
                      <div class="head">Download TMA</div>
                      <?php foreach ($tmaPapers as $key => $tmaMedium) : 
                        $url = Yii::$app->amazons3->getDownloadMediaUrl($tmaMedium->media->cdn_path, $tmaMedium->media->filename);
                        $codeKey = !empty($tmaMedium->medium_code) ?  $tmaMedium->medium_code : $tmaMedium->subject_code ;
                      ?>
                      <div class="downlodwrap <?= $key ? 'd-none' : ''?>  js-tmaMediums js-tmaMedium<?= $codeKey ?>">
                          <div class="downloadtext">
                            <img class="u-img" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/pdf.png"/> 
                            <span><?php echo !empty($tmaMedium->mediumCode) ? $tmaMedium->mediumCode->name : $tmaMedium->subjectCode->name ; ?></span> 
                          </div>
                          <div class="downlaod">
                              <a href="<?= $url ?>">
                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/download-icon.svg"/>
                              </a>
                          </div>
                      </div>
                      <?php endforeach;?>
                  </div>
                  <?php
                    $form = ActiveForm::begin([
                        'id' => 'TmaForm',
                        'options' => [
                            'class' => 'widget__wrapper-searchFilter is__form',
                            'autocomplete' => 'off',
                            'enctype' => 'multipart/form-data'
                        ],
                    ]);
                  ?>
                  <!-- <input name="is_tma_draft" class="js-isTmaDraft" type="hidden" value="<?=''// $model->is_tma_draft; ?>" /> -->
                  <div class="tma-wrapper__downloadsection-section" style="width: 100%;">
                    <div class="row uploadsection" style="margin-bottom:50px; width: 100%;">
                    
                      
                      <?php 
                        $academicYearCode =  common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]);
                        $academicYearCode = array_keys($academicYearCode)[0];
                      ?>
                        <input name="academicYearCode" type="hidden" value="<?= $academicYearCode; ?>" />
                        <!-- <select name="academicYearCode" class="chzn-search chznSearchSingle ">
                          </?php
                            $academicYearCode =  common\models\AcademicYear::getAcademicYearDropdown();
                            foreach ($academicYearCode as $key => $academicYear) :
                            
                          ?>
                            <option value="</?= $key ?>"></?= $academicYear; ?></option>
                          </?php endforeach; ?>  
                        </select> -->
                      
                      <div class="col-lg-12">
                        <div class="is__form__label is__form__label__required">
                          <div class="is__form__label--title">Select Medium To Upload</div>
                        </div>
                        <div class="chsn-noSearch">
                          <div class="cop-form--container">
                            <div class="dropdowns-customized chosen fs14__regular">
                              <select name="mediumCode" data-placeholder="Choose medium" class="chzn-search chznSearchSingle ">
                              <!-- </?php
                              $mediumOptions =  common\models\Medium::getStudyMediumDropdown();
                              foreach ($mediumOptions as $key => $medium) :
                                
                                ?>
                                <option value="</?= $key ?>"></?= $medium; ?></option>
                              </?php endforeach; ?>   -->

                              <?php
                              foreach ($tmaPapers as $key => $medium) :
                                $key = !empty($medium->medium_code) ?  $medium->medium_code : NULL ;
                                ?>
                                <option value="<?= $key ?>"><?php echo !empty($medium->mediumCode) ? $medium->mediumCode->name : $medium->subjectCode->name ; ?></option>
                              <?php endforeach; ?> 
                              </select>
                            </div>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="head">Upload Files</div>
                      <div class="uploadsection">
                        <div class="form-group ">
                          <?=
                            $form->field($model, 'tma_papers', [
                            'template' => "{label}\n <div class='custom-upload'><input id='newTma' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' value='$filename' />
                                <label><span class='custom-upload--button tmaDraftUpload'><i class='fa fa-upload'></i> Browse…{input}</span></label>
                                </div> <span class='upload-info'>(Type: PDF, Max Size : 5MB)</span> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']
                            ])
                            ->fileInput(['class' => 'd-none photoUpload', 'accept'=>"application/pdf"])
                            ->label(False)
                          ?>
                          <!-- <div class="custom-upload">
                            <input type="text" class="form-control is__form__field inputUpload" placeholder="Upload your file">
                              <label><span class="custom-upload--button"><i class="fa fa-upload"></i> Browse…<input type="hidden" name="" value="">
                                <input type="file" class="d-none photoUpload" name=""></span>
                              </label>
                          </div> 
                          <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 5MB)</span> 

                          <p class="help-block help-block-error"></p> -->
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <?php
                        $path = $filename ="";
                        // if ($model->is_tma_draft == 1) {

                    ?>
                      <div class="col-lg-12 js-tmaDraftPreviewDiv hide">
                        <div class="is__form__label">
                          <div class="head" style="text-align: center; padding-bottom: 12px; font-size: 1.125rem; font-family: "NunitoBold",Arial,sans-serif;">Preview Tma</div>
                          
                        </div>
                        <ul class="steplist" style="text-align: center; padding-bottom: 12px; font-size: 1.025rem; font-family: "NunitoBold",Arial,sans-serif;">

                          <li class="item" style="font-size: 1.075rem;"><span>Note</span> - Before submit please preview your TMA, You Can Re-Upload Your TMA Once only within the 7 Days of Your Uploaded Date.</li>
                        
                            <?php
                              $path = $filename ="";
                              if(!empty($media)){
                                $path = Yii::$app->amazons3->getPrivateMediaUrl( $media->cdn_path).'#toolbar=0';
                                $filename = $media->filename;
                              }
                              // echo Html::a("<span class='fa fa-file-pdf-o' style='font-size: 30px;'><span class='title'></span>" , $path , ['class' => ' js-tmaDraftPreview', 'title' => $filename, 'data-fancybox' => '']);
                              
                            ?>
                            <iframe src="" title="" class="js-tmaDraftPreview" style="width: 550px;height: 400px;" ></iframe>
                            <!-- <div class="head">Click here to preview</div> -->
                        </ul> 
                            
                          
                      </div>
                    <?php //} ?>
                  </div>
                  <div class="row">
                    <div class="col-md-12 col-xs-12">
                      <div class="form-group">
                        <div class="grouping equal-button grouping__leftAligned pull-right">
                          <?php 
                          // $btnText = 'Next';
                          // $additionalClass = '';
                          //   if($model->is_tma_draft == 1){
                            if(!empty($subjectModel->tma_media_id)){
                              $btnText = 'ReUpload TMA';
                            }else{
                              $btnText = 'Submit';
                            }
                              
                              $additionalClass = 'js-finalSubmit';
                            // }
                          ?>
                            <button type="submit" class="button blue small js-buttonFinalDraft <?=$additionalClass?>"><?=$btnText?></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php ActiveForm::end(); ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
