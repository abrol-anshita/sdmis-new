<?php

use frontend\models\SubjectExpertForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\SubjectExpert;
use common\models\SubjectExpertAddress;
use common\models\SubjectExpertDocument;
use common\models\SubjectExpertEmployment;
use common\models\SubjectExpertQualification;
use common\models\caching\ModelCache;
use common\models\SubjectExpertApplication;
use common\models\Course;
use common\models\MstQualification;
use common\models\Subject;
use common\models\MstUniversity;

$genderArr = SubjectExpert::getGenderDropdown();
$subjectExpertAddress = SubjectExpertAddress::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,  'OrderBy' => ['address_type']]);
$bannerUrl = Yii::$app->params['staticHttpPath'] . "/images/banner/default-banner.jpg"; 
$memberQualifications = [];
$universityArr = [];
$degreeArr = [];
if(!empty($model)){
    $memberQualifications = SubjectExpertQualification::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
    $universityArr = MstUniversity::getUniversityDropdown();
    $degreeArr = MstQualification::getQualificationDropdown();
}
$memberEmployments = [];

if(!empty($model)){
    $memberEmployments = SubjectExpertEmployment::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
}
$documents = [];
if (!empty($model->id)) {
    $memberDocument = \common\models\SubjectExpertDocument::findBySubjectExpertId($model->id, [
                'selectCols' => [
                    'media.id AS mediaId', 'media.filename', 'media.cdn_path', 'media.media_type', 'subject_expert_document.*'
                ],
                'joinMedia' => 'innerJoin',
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL]);
    if (!empty($memberDocument)) {
        foreach ($memberDocument as $docs) {
            $documents[] = [
                'id' => $docs['id'],
                'mediaType' => $docs['media_type'],
                'type' => $docs['type'],
                'mediaId' => $docs['mediaId'],
                'fileName' => $docs['filename'],
                'cdnPath' => Yii::$app->amazons3->getPrivateMediaUrl($docs['cdn_path'] ),
                'modified_date' => $docs['created_on']
            ];
        }
    }
}
$hideClass = '';
if($model->form_step == SubjectExpertForm::FORM_STEP_4){
    $hideClass = "hide";
}
$subjectList = Subject::getAllSubjectDropdown();
$memberTypes = SubjectExpertApplication::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);

?>

<?php
$form = ActiveForm::begin([
            'id' => 'SubjectExpertForm',
            
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);

echo Html::activeHiddenInput($model, 'id');
echo Html::activeHiddenInput($model, 'guid');
?>    
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('_tabs.php', ['review' => 1]) ?>
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-eye"></span>Review</div>
                <div class="is__review-container">
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Please Confirm The Details Entered By You: (Basic Details)</span> <a class="icon" href="<?= Url::toRoute(['basic-details']) ?>"><span class="fa fa-pencil"></span></a></div> 
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Applying For</span>
                                <span class="is__review-section__list--detail">
                                <strong>
                                    <?php     
                                        $i = 1;             
                                        foreach($memberTypes as $memberType) { 
                                            echo SubjectExpert::getTypeDrodown()[$memberType['type']]; 
                                            if($i < count($memberTypes)){
                                                echo ", ";
                                            } 
                                            $i++;
                                        } 
                                    ?>
                                </strong>
                                </span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Name</span>
                                <span class="is__review-section__list--detail"><?= $model->name; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Date Of Birth</span>
                                <span class="is__review-section__list--detail"><?= $model->date_of_birth; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Gender</span>
                                <span class="is__review-section__list--detail"><?= $genderArr[$model->gender]; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Mobile</span>
                                <span class="is__review-section__list--detail"><?= $model->mobile; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Email</span>
                                <span class="is__review-section__list--detail"><?= $model->email; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Designation</span>
                                <span class="is__review-section__list--detail"><?= $model->designation; ?></span>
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
                                <span class="is__review-section__list--detail"><?= $model->retirement_date; ?></span>
                            </li>
                        </ul>  
                    </div>
                    <?php
                        $count = 1;
                        if(!empty($subjectExpertAddress)) :
                            foreach($subjectExpertAddress as $address) :
                                if($address->address_type == SubjectExpertAddress::ADDRESS_TYPE_PERMANENT): 
                                    $address_type = 'Permanent';
                                else : 
                                    $address_type = 'Coresspondence';
                                endif;
                    ?>
                        <div class="is__review-section multi">
                            <div class="is__review-section--title"><span class="text"><?=$address_type?> Address Details</span> <a class="icon" href="<?= Url::toRoute(['basic-details']) ?>"><span class="fa fa-pencil"></span></a></div>
                            <ul class="is__review-section__list">
                                <li class="single">
                                    <span class="is__review-section__list--field">House / Flat No</span>
                                    <span class="is__review-section__list--detail"><?= $address->address1; ?></span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Street / Village</span>
                                    <span class="is__review-section__list--detail"><?= $address->address2; ?></span>
                                </li>
                                <li class="single">
                                    <span class="is__review-section__list--field">Address 3</span>
                                    <span class="is__review-section__list--detail"><?= $address->address3; ?></span>
                                </li>
                                <li class="single">
                                    <span class="is__review-section__list--field">Country</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\Country::getName($address->country_code); ?> </span>
                                </li>
                                <li class="single">
                                    <span class="is__review-section__list--field">State/UT</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($address->state_code); ?> </span>
                                </li>
                                <li class="single">
                                    <span class="is__review-section__list--field">District</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($address->district_code); ?> </span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Pin Code</span>
                                    <span class="is__review-section__list--detail"><?= $address->pincode; ?> </span>
                                </li>                                
                            </ul>    
                        </div>
                        <?php
                            endforeach;
                            endif;
                        ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Subject Details</span> <a class="icon" href="<?= Url::toRoute(['other-details']) ?>"><span class="fa fa-pencil"></span></a></div> 
                            <?php foreach($model->subjects as $subject): ?>
                            <ul class="is__review-section__list">                            
                                <li>
                                    <span class="is__review-section__list--field">Subject</span>
                                    <span class="is__review-section__list--detail"><?=\common\models\Subject::getName($subject['subject_code']) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Medium Code</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\Medium::getName($subject['medium_code']) ?></span>
                                </li>
                            </ul>  
                            <?php endforeach; ?>
                        </div>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Qualification Details</span> <a class="icon" href="<?= Url::toRoute(['other-details']) ?>"><span class="fa fa-pencil"></span></a></div> 
                            <?php foreach($model->qualifications as $qualification): ?>
                            <ul class="is__review-section__list">                            
                                <li>
                                    <span class="is__review-section__list--field">Board/University</span>
                                    <span class="is__review-section__list--detail"><?=$universityArr[$qualification['board_university_id']] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Qualification Degree</span>
                                    <span class="is__review-section__list--detail"><?= $degreeArr[$qualification['qualification_degree_id']] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Division</span>
                                    <span class="is__review-section__list--detail"><?= $qualification['division'] ? SubjectExpertQualification::getDivisionDropdown()[$qualification['division']] : 'Nil' ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Subjects</span>
                                    <span class="is__review-section__list--detail"><?= $qualification['subject'] ? $qualification['subject'] : 'Nil' ?></span>
                                </li>
                            </ul>  
                            <?php endforeach; ?>
                        </div>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Employment Details</span> <a class="icon" href="<?= Url::toRoute(['other-details']) ?>"><span class="fa fa-pencil"></span></a></div> 
                            <?php foreach($model->employments as $employment): ?>
                            <ul class="is__review-section__list">                           
                                <li>
                                    <span class="is__review-section__list--field">Office Name</span>
                                    <span class="is__review-section__list--detail"><?=$employment['office_name'] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Designation</span>
                                    <span class="is__review-section__list--detail"><?= $employment['designation'] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Start Date</span>
                                    <span class="is__review-section__list--detail"><?= $employment['start_date'] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">End Date</span>
                                    <span class="is__review-section__list--detail"><?= $employment['end_date'] ?></span>
                                </li>
                            </ul>  
                            <?php endforeach; ?>
                        </div>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Documents</span> <a class="icon" href="<?= Url::toRoute(['document-upload']) ?>"><span class="fa fa-pencil"></span></a></div> 
                                <ul class="is__review-section__img-wrap">
                                    <?php if (!empty($documents)): ?>
                                        <?php foreach ($documents as $value): ?>
                                            <li>
                                                <a href="javascript:;">
                                                    <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdnPath']) ?>">
                                                        <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdnPath']) ?>" alt="image" />
                                                        <!-- <//?php if($studentModel->application_status == Student::APPLICATION_STATUS_PENDING): ?>
                                                            <span class="croppingImages" data-id="<//?= $value['mediaId'] ?>" data-studentguid="<//?= $studentModel->guid ?>" title="Resize or Crop Media" data-path="<//?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdn_path']) ?>" style="height: 25px; width: 25px;background-color: #e73c51;border-radius: 50%;display: inline-block;cursor: pointer;position: absolute; right: 10px; top: 5px;"><i class="fa fa-crop" style="color: #fff;left: 5px;top: 3px;position: relative;"></i></span>
                                                        <//?php endif;?> -->
                                                        <figcaption>
                                                            <?= \common\models\StudentDocument::getTypeName($value['type']); ?>
                                                            <br>
                                                            <?php //$date = !empty($value['modified_date']) ?  $value['modified_date'] :  $value['created_on']?>
                                                            <small>
                                                                Doc Upload/Re-upload On:<?= (!empty($value['created_on']) && $value['created_on'] <= time()) ? '(' . date('d-F-Y h:i A', $value['created_on']) . ')' : '' ?>
                                                            </small>
                                                            <br/>
                                                            <small>
                                                                <?= (!empty($value['modified_date']) && $value['modified_date'] <= time()) ? 'Doc commented On (' . date('d-F-Y h:i A', $value['modified_date']) . ')' : '' ?>
                                                            </small>
                                                        </figcaption>
                                                    </figure>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <?php if (empty($disableClassP1) && $model->form_step != SubjectExpertForm::FORM_STEP_4): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="is__form__sub-head bg-warning">
                                        <div class="is__form__sub-head--title">
                                        <div class="form-group">
                                                        <div class="checkbox pull-left">
                                                            <label>
                                                                <input id="accept" name="accept" value="1" type="checkbox" required>
                                                                <span for="">I hereby declare that the details furnished above are true and correct to the best of my knowledge</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                            <button type="submit" class='button button--right-res-full button--small button--radius blue'>Final Submit</button>                        
                            <!-- <?= Html::button('Final Submit', ['/subject-expert/review'], ['class' => 'button button--right-res-full button--small button--radius blue']) ?> -->
                        </div>
                        <?php endif;?>
                </div>
        </div>
    </div>  
</div>

                                           
                                
<?php ActiveForm::end(); ?>