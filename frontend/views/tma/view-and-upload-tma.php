<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

$this->registerJs('TmaController.createUpdate()');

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
                <p class="text">Due Date - 31/1/2022, 11:59 PM</p>

                <h3 class="tma-wrapper__contentsection-subhead">Instructions</h3>
                <ul class="steplist">
                  <li class="item"><span>Step 1</span> - Select the language in which you want to submit TMA from the Dropdown.</li>
                  <li class="item"><span>Step 2</span> - Download TMA files using download icon <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/download-icon.svg"/></li>
                  <li class="item"><span>Step 3</span> - Scan you handwritten or typed TMA pages and Click on "Browse files" button to upload TMA response We accept only *.jpg and *.png file formats. The maximum file size is 2MB</li>
                  <li class="item"><span>Step 4</span> - Please ensure uploaded files are in correct order. You can drag the files Up/Down to change the order.</li>
                  <li class="item"><span>Step 5</span> - Please ensure uploaded files are readable. Use the preview button to verify the quality of the uploaded files</li>
                  <li class="item"><span>Step 6</span> - Please ensure uploaded files do not contain any personal information like Name, phone, Reference No or Enrollment No</li>
                  <li class="item"><span>Step 7</span> - Once the files are selected, upload TMA files by clicking on the Submit button. You can update TMA response and re-submit it until an Evaluator is assigned or due date has passed.</li>
                </ul>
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
                <div class="row" style="margin-top:50px;">
                    <div class="col-lg-4">
                    
                      <div class="is__form__label is__form__label__required">
                        <div class="is__form__label--title">Select Medium</div>
                      </div>
                      <div class="chsn-noSearch">
                        <div class="cop-form--container">
                          <div class="dropdowns-customized chosen fs14__regular">
                            <select name="mediumCode" data-placeholder="Choose medium" class="chzn-search chznSearchSingle medium-code">
                            <?php
                            foreach ($tmaPapers as $key => $medium) :
                              $codeKey = !empty($medium->medium_code) ?  $medium->medium_code : $medium->subject_code ;
                              ?>
                              <option value="<?= $codeKey ?>"><?php echo !empty($medium->mediumCode) ? $medium->mediumCode->name : $medium->subjectCode->name ; ?></option>
                            <?php endforeach; ?>  
                            </select>
                          </div>
                          
                        </div>
                      </div>
                    </div>

                </div>

                <div class="tma-wrapper__downloadsection">
                  <div class="tma-wrapper__downloadsection-section download">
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
                    // $form = ActiveForm::begin([
                    //     'id' => 'TmaForm',
                    //     'options' => [
                    //         'class' => 'widget__wrapper-searchFilter is__form',
                    //         'autocomplete' => 'off',
                    //         'enctype' => 'multipart/form-data'
                    //     ],
                    // ]);
                  ?>
                  <div class="tma-wrapper__downloadsection-section">
                    <div class="head">Upload Files</div>
                      <div class="uploadsection">
                        <div class="form-group ">
                          <?=
                            $form->field($model, 'tma_papers', [
                            'template' => "{label}\n <div class='custom-upload'><input id='newTma' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' />
                                <label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label>
                                </div> <span class='upload-info'>(Type: PDF, Max Size : 5MB)</span> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']
                            ])
                            ->fileInput(['class' => 'd-none photoUpload',])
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
                    <div class="col-md-12 col-xs-12">
                      <div class="form-group">
                        <div class="grouping equal-button grouping__leftAligned pull-right">
                          <button type="submit" class="button blue small">Submit</button>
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
