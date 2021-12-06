<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>
<div class="student-dashboard">
<div class="container">
  <div class="row">
    <div class="col-12">
      <div class="student-dashboard__content mb-4">
        <div class="col-lg-12 pt-4 pb-4">
          <div class="tma-wrapper">
            <div class="tma-wrapper__contentsection">
              <h2 class="tma-wrapper__contentsection-head">View and Upload TMA</h2>
              <h3 class="tma-wrapper__contentsection-subhead mb-0">Business Studies TMA</h3>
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
             
              <div class="row" style="margin-top:50px;">
                  <div class="col-lg-6">swdfsfs</div>
              </div>

              <div class="tma-wrapper__downloadsection">
                  <div class="tma-wrapper__downloadsection-section download">
                      <div class="head">Download TMA</div>
                      <div class="downlodwrap">
                          <div class="downloadtext"><img class="u-img" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/pdf.png"/> <span>English TMA</span> </div>
                          <div class="downlaod"><a href="javascript:;"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/download-icon.svg"/></a></div>
                      </div>
                  </div>
                  <div class="tma-wrapper__downloadsection-section">
                     <div class="head">Upload Files</div>
                  </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
