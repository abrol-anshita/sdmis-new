<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <?= $this->render('partials/_dashboard-header.php'); ?>

                   <div class="inner__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="inner__wrapper__head">E-Services</div>
                                <div class="inner__wrapper__main">
                                    <div class="document__wrapper fees__wrapper">
                                        <div class="fees__wrapper__block">
                                             
                                            <div class="table-responsive">
                                                <table class="table table--customize table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Title</th>
                                                            <th>Fee</th>
                                                            <th>Action</th> 
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                     <?php   foreach($eservices as $eservice): ?>
                                                        <tr>
                                                            <td><?= $eservice['title']; ?></td>
                                                            <td><?= $eservice['fee']; ?></td>
                                                            <td>
                                                                <div class="is__button__container--right">
                                                                   <?php if($eservice['id'] == common\models\Eservice::ADD_SUBJECT){
                                                                       $url = "/eservice/add-subject";
                                                                       
                                                                   }else if(in_array($eservice['id'], [common\models\Eservice::NAME_CORRECTION,
                                                                                                       common\models\Eservice::NAME_CHANGE,
                                                                                                       common\models\Eservice::FATHER_NAME_CORRECTION,
                                                                                                       common\models\Eservice::FATHER_NAME_CHANGE,
                                                                                                       common\models\Eservice::MOTHER_NAME_CORRECTION,
                                                                                                       common\models\Eservice::MOTHER_NAME_CHANGE,
                                                                                                       common\models\Eservice::GUARDIAN_NAME_CHANGE,
                                                                                                       common\models\Eservice::GUARDIAN_NAME_CORRECTION])){
                                                                       $url = "/eservice/update-details?guid=".$eservice['guid'] ;
                                                                   }
                                                                   else if(in_array($eservice['id'], [common\models\Eservice::RELIGION_CHANGE,
                                                                                                       common\models\Eservice::PREV_QUALIFICATION_CHANGE,
                                                                                                       common\models\Eservice::STUDY_MEDIUM_CHANGE,
                                                                                                       common\models\Eservice::SOCIAL_CATEGORY_CHANGE,
                                                                                                       common\models\Eservice::DISABILITY_CHANGE,
                                                                                                       common\models\Eservice::GENDER_CHANGE,
                                                                                                      ])){
                                                                       $url = "/eservice/other-details-change?guid=".$eservice['guid'] ;
                                                                   }
                                                                   
                                                                   else if($eservice['id'] == common\models\Eservice::STUDY_CENTER_CHANGE )                                                                                                     {
                                                                       $url = "/eservice/change-study-center?guid=".$eservice['guid'] ;
                                                                   }
                                                                   else if($eservice['id'] == common\models\Eservice::PHOTOGRAPH_CHANGE )                                                                                                     {
                                                                       $url = "/eservice/photograph-change?guid=".$eservice['guid'] ;
                                                                   }
                                                                   else if(in_array($eservice['id'], [common\models\Eservice::DOB_CORRECTION, common\models\Eservice::DOB_CHANGE ]))                                                                                                     {
                                                                       $url = "/eservice/update-dob?guid=".$eservice['guid'] ;
                                                                   }
                                                                   else{
                                                                       $url = "/eservice/duplicate-document?guid=".$eservice['guid'] ;
                                                                   }?>
 <a href="<?php echo $url;?>" class="button  button--small blue">Edit</a>
                                                                </div>
                                                            </td> 
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
<!--                                            <div class="fees__wrapper__block--additional-text">Note : Msg Goes here</div>-->
                                        </div>
                                         
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div> 


