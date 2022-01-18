<?php

use common\models\SubjectExpert;
use common\models\SubjectExpertApplication;
use common\models\caching\ModelCache;
use common\models\Course;

$genderArr = SubjectExpert::getGenderDropdown();
$memberTypes = SubjectExpertApplication::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
?>
<section class="widget__wrapper">
    <div class="is__review-container">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
        
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?>
       
        <div class="is__review-section has-margin-top-20">
        
            <div class="is__review-section--title has-margin-top-10"><span class="text">Basic Details </span></div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">Applying For</span>
                    <span class="is__review-section__list--detail"><?php     
                                        $i = 1;             
                                        foreach($memberTypes as $memberType) { 
                                            echo SubjectExpert::getTypeDrodown()[$memberType['type']]; 
                                            if($i < count($memberTypes)){
                                                echo ", ";
                                            } 
                                            $i++;
                                        } 
                                    ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Name</span>
                    <span class="is__review-section__list--detail"><?= strtoupper($model->name) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Application No</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->application_no) ? $model->application_no : "-"; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Date Of Birth</span>
                    <span class="is__review-section__list--detail"><?= \components\Helper::mask(date('d-m-Y', strtotime($model->date_of_birth))) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Gender</span>
                    <span class="is__review-section__list--detail"><?= $genderArr[$model->gender]; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Mobile</span>
                    <span class="is__review-section__list--detail"> <?= Yii::$app->user->identity->mobile; ?></span>
                </li>
                
                <li>
                    <span class="is__review-section__list--field">Email</span>
                    <span class="is__review-section__list--detail">
                        <?= \components\Helper::emailMasking(Yii::$app->user->identity->email); ?>
                    </span>
                </li>
                
                <li>
                    <span class="is__review-section__list--field">Designation</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->designation) ? $model->designation : "-"; ?></span>
                </li>
                
               
                <li>
                    <span class="is__review-section__list--field">Level</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->level) ? Course::getSubjectExpertCourseDropDown()[$model->level] : '' ?></span>
                </li>
            
                <li>
                    <span class="is__review-section__list--field">Years Of Experience</span>
                    <span class="is__review-section__list--detail"><?= $model->experience_year; ?></span>
                </li>
                
                <li>
                    <span class="is__review-section__list--field">Aadhaar No</span>
                    <span class="is__review-section__list--detail"><?= $model->aadhaar_no; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Retirement Date</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->retirement_date) ? $model->retirement_date : "-"; ?></span>
                </li>
                
               
                
            </ul>
           
            <?= $this->render('partials/_parmanent_address.php', ['model' => $model]) ?>
            <?= $this->render('partials/_cross_address.php', ['model' => $model]) ?>
            <?= $this->render('partials/_subject_details.php', ['model' => $model]) ?>  
            <?= $this->render('partials/_qualification_details.php', ['model' => $model]) ?>
            <?= $this->render('partials/_employment_details.php', ['model' => $model]) ?>
            <?= $this->render('partials/_document_details.php', ['model' => $model]) ?>
            

        </div>
    </div>
</section>




