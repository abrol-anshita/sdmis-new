<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

$this->registerJs('TmaController.createUpdate()');
?>
<div class="student-dashboard">
<div class="container">
  <div class="row">
    <div class="col-12">
      <div class="student-dashboard__content mb-4"> 
     
           <div class="col-lg-12 pt-4 pb-4">
               <div class="tma-wrapper">
                   <div class="tma-wrapper__contentsection">
                       <h2 class="tma-wrapper__contentsection-head">Tutor Marked Assignments (TMA)</h2>
                       <h3 class="tma-wrapper__contentsection-subhead">Instructions</h3>
                       <ul class="steplist">
                            <li class="item"><span>Step 1</span> - Choose TMA and click on View & Upload TMA button.</li>
                            <li class="item"><span>Step 2</span> - TMA page opens. Download TMA and attach the response.</li>
                       </ul>
                       <p class="text">
                       (Track TMA status from the bottom of each card.)<br/>
                       <strong>(Note: If you do not see any TMAs listed below, it means either they are not applicable to the subjects you have chosen or they are not enabled for you as of now.)</strong>
                       </p>
                   </div>

                    <div class="tma-wrapper__tmalist">
                    <?php
                                       
                        foreach ($tma as $tmaPapers) :
                            // echo '<pre>';print_r($tma);die;
                        ?>
                            <div class="tma-wrapper__tmalist-list js-tmaSubjectSection">
                                <div class="date">DUE DATE - 31/1/2022</div>
                                <h3 class="title"><?php echo $tmaPapers[0]->subjectCode->name; ?> - <?php echo $tmaPapers[0]->subjectCode->code; ?></h3>
                                <div class="row" >
                                    <div class="col-lg-12">
                                    
                                    <div class="is__form__label is__form__label__required">
                                        <div class="is__form__label--title">Select Medium</div>
                                    </div>
                                    <div class="chsn-noSearch">
                                        <div class="cop-form--container">
                                        <div class="dropdowns-customized chosen fs14__regular">
                                            <select data-placeholder="Choose medium" class="chzn-search chznSearchSingle medium-code">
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
                                <?php foreach ($tmaPapers as $key => $tmaMedium) : 
                                    $url = Yii::$app->amazons3->getDownloadMediaUrl($tmaMedium->media->cdn_path, $tmaMedium->media->filename);
                                    $codeKey = !empty($tmaMedium->medium_code) ?  $tmaMedium->medium_code : $tmaMedium->subject_code ;
                                ?>
                                <a class="link <?= $key ? 'd-none' : ''?>  js-tmaMediums js-tmaMedium<?= $codeKey ?>" href="<?= $url ?>">Download Tma In <?php echo !empty($tmaMedium->mediumCode) ? $tmaMedium->mediumCode->name : $tmaMedium->subjectCode->name ; ?></a>
                                
                                <?php endforeach;?>
                                <a class="link" href="<?= \yii\helpers\Url::toRoute(['/tma/view-and-upload-tma', 'subjectCode' => $tmaPapers[0]->subject_code ]) ?>">Upload TMA</a>
                            </div>
                        <?php endforeach; ?>
                        
                    </div>


               </div>
           </div>
       
      </div>
    </div>
  </div>
</div>
