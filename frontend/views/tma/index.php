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
                   </div>

                    <div class="tma-wrapper__tmalist">
                    <?php
                                       
                        foreach ($tma as $tmaPapers) :
                            // echo '<pre>';print_r($tma);die;
                        ?>
                            <div class="tma-wrapper__tmalist-list">
                                <div class="date">DUE DATE - <?= date('d-M-Y', strtotime($tmaDueDate))?></div>
                                <h3 class="title"><?php echo $tmaPapers[0]->subjectCode->name; ?> - <?php echo $tmaPapers[0]->subjectCode->code; ?></h3>
                                <a class="link" href="<?= \yii\helpers\Url::toRoute(['/tma/view-and-upload-tma', 'subjectCode' => $tmaPapers[0]->subject_code ]) ?>">View and Upload TMA</a>
                            </div>
                        <?php endforeach; ?>
                        
                    </div>


               </div>
           </div>
       
      </div>
    </div>
  </div>
</div>
