<?php

use accreditation\models\form\MemberForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Member;
use common\models\MemberAddress;
use common\models\MemberDocument;
use common\models\MemberEmployment;
use common\models\MemberQualification;
use common\models\caching\ModelCache;
use common\models\MemberApplication;
use common\models\MstCourse;
use common\models\MstQualification;
use common\models\MstSubject;
use common\models\MstUniversity;

$genderArr = Member::getGenderDropdown();
$memberAddress = MemberAddress::findByMemberId($model->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,  'OrderBy' => ['address_type']]);
$bannerUrl = Yii::$app->params['staticHttpPath'] . "/images/banner/default-banner.jpg"; 
$memberQualifications = [];
$universityArr = [];
$degreeArr = [];
if(!empty($model)){
    $memberQualifications = MemberQualification::findByMemberId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
    $universityArr = MstUniversity::getUniversityDropdown();
    $degreeArr = MstQualification::getQualificationDropdown();
}
$memberEmployments = [];

if(!empty($model)){
    $memberEmployments = MemberEmployment::findByMemberId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
}
$documents = [];
if (!empty($model->id)) {
    $memberDocument = \common\models\MemberDocument::findByMemberId($model->id, [
                'selectCols' => [
                    'media.id AS mediaId', 'media.filename', 'media.cdn_path', 'media.media_type', 'member_document.*'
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
                'cdnPath' => Yii::$app->amazons3->getPrivateMediaUrl($docs['cdn_path'] ) 
            ];
        }
    }
}
$hideClass = '';
if($model->form_step == MemberForm::FORM_STEP_4){
    $hideClass = "hide";
}
$subjectList = MstSubject::getAllSubjectDropdown();
$memberTypes = MemberApplication::findByMemberId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);

?>

<?php
$form = ActiveForm::begin([
            'id' => 'MemberForm',
            
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);

echo Html::activeHiddenInput($model, 'id');
echo Html::activeHiddenInput($model, 'guid');
?>

<body class="voc">

    <div class="c-bodywrap">
        <!--Body content section start-->
        <div class="c-bodycontentwrap c-bodycontentwrap--withRadius c-bodycontentwrap--design2 c-bodycontentwrap-xs">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="c-bodycontentwrap__centerwrap withShadow-1">

                            <div id="printContainer" class="form__container-review review-frontend">

                                <table cellpadding="0" cellspacing="0" class="maintable maintable__v2 bg-clrv2">
                                    <tbody><tr>
                                            <td class="fullwidth">

                                            <table cellpadding="0" cellspacing="0" class="section section__v1">
                                                <tr>
                                                    <td class="fullwithline">
                                                        
                                                        <table cellpadding="0" cellspacing="0" class="tablebase tablebase__v5">
                                                            <tr>
                                                                <td class="table-item1">
                                                                    
                                                                    <table cellpadding="0" cellspacing="0" class="dataview dataview__v5">
                                                                        <tr>
                                                                            <th class="dataview-head pfs15 bg-clrv1">Please Confirm The Details Entered By You: Basic Details (Step 1)
                                                                            <a href="<?= Url::toRoute(['basic-details',  ]) ?>"><span class="edit-bt small green button <?=$hideClass ?>">
                                                                                                                                                Edit
                                                                                                                                            </span></a>
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Aplying For </td>
                                                                                        <td class="table-item2">: <strong>
                                                                                            <?php     
                                                                                                $i = 1;             
                                                                                                foreach($memberTypes as $memberType) { 
                                                                                                    echo Member::getTypeDrodown()[$memberType['type']]; 
                                                                                                    if($i < count($memberTypes)){
                                                                                                        echo ", ";
                                                                                                    } 
                                                                                                    $i++;
                                                                                                } 
                                                                                            ?></strong>
                                                                                        </td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Name  </td>
                                                                                        <td class="table-item2">: <strong><?= $model->name ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Date Of Birth</td>
                                                                                        <td class="table-item2">: <strong> <?= $model->date_of_birth; ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Gender </td>
                                                                                        <td class="table-item2">: <strong>
                                                                                           <?= $genderArr[$model->gender] ?>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Mobile </td>
                                                                                        <td class="table-item2">: <strong><?= $model->mobile ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Email </td>
                                                                                        <td class="table-item2">: <strong><?= $model->email ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Designation </td>
                                                                                        <td class="table-item2">: <strong><?= $model->designation ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Level </td>
                                                                                        <td class="table-item2">: <strong><?= !empty($model->level) ? MstCourse::getMemberCourseDropDown()[$model->level] : '' ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Subject </td>
                                                                                        <td class="table-item2">: <strong><?= (!empty($model->subject_code)) ? $subjectList[$model->subject_code] : '' ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Years Of Experience </td>
                                                                                        <td class="table-item2">: <strong><?= $model->experience_year ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Aadhaar No </td>
                                                                                        <td class="table-item2">: <strong><?= $model->aadhaar_no ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v2">
                                                                                    <tr>
                                                                                        <td class="table-item1">Retirement Date </td>
                                                                                        <td class="table-item2">: <strong><?= !empty($model->retirement_date) ? $model->retirement_date : 'Not Retired' ?></strong></td>
                                                                                    </tr>
                                                                                    
                                                                                </table>

                                                                            </td>
                                                                        </tr>

                                                                    </table>

                                                                </td>
                                                                
                                                            </tr>
                                                        </table>

                                                    </td>
                                                </tr>
                                            </table>

                                            <table cellpadding="0" cellspacing="0" class="section section__v1">
                                                <tr>
                                                    <td class="fullwithline">

                                                        <table cellpadding="0" cellspacing="0" class="tablebase tablebase__v1">
                                                            <tr>
                                                        <?php
                                                            $count = 1;
                                                            if(!empty($memberAddress)) :
                                                                foreach($memberAddress as $address) :
                                                                if($address->address_type == MemberAddress::ADDRESS_TYPE_PERMANENT): 
                                                                    $address_type = 'Permanent';
                                                                else : 
                                                                    $address_type = 'Coresspondence';
                                                                endif;
                                                        ?>
                                                            
                                                                <td class="table-item<?=$count; ?>">
                                                                    <table cellpadding="0" cellspacing="0" class="dataview dataview__v5">
                                                                        <tr>
                                                                            <th class="dataview-head pfs15 bg-clrv1"><?=$address_type ?> Address
                                                                            <a href="<?= Url::toRoute(['basic-details', ]) ?>">
                                                                                <span class="edit-bt small green button <?=$hideClass ?>">Edit</span>
                                                                            </a>
                                                                            </th>
                                                                            
                                                                        </tr>
                                                                        
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v3">
                                                                                    <tr>
                                                                                        <td class="table-item1">Address 1</td>
                                                                                        <td class="table-item2">: <strong><?= $address->address1 ?></strong></td>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v3">
                                                                                    <tr>
                                                                                        <td class="table-item1">Address 2 </td>
                                                                                        <td class="table-item2">: <strong><?= $address->address2 ?></strong></td>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                
                                                                                </table>

                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v3">
                                                                                    <tr>
                                                                                        <td class="table-item1">Address 3</td>
                                                                                        <td class="table-item2">: <strong><?= $address->address3 ?></strong></td>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                
                                                                                </table>

                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v3">
                                                                                    <tr>
                                                                                        <td class="table-item1">Country</td>
                                                                                        <td class="table-item2">: <strong><?= !empty($address->country_code) ? \common\models\MstCountry::getName($address->country_code) : '' ?></strong></td>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v3">
                                                                                    <tr>
                                                                                        <td class="table-item1">State </td>
                                                                                        <td class="table-item2">: <strong><?= !empty($address->state_code) ? \common\models\MstState::getName($address->state_code) : '' ?></strong></td>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v3">
                                                                                    <tr>
                                                                                        <td class="table-item1">District</td>
                                                                                        <td class="table-item2">: <strong><?= !empty($address->district_code) ? \common\models\MstDistrict::getName($address->district_code) : ''  ?></strong></td>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-item1">
                                                                                
                                                                                <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v3">
                                                                                    <tr>
                                                                                        <td class="table-item1">Pincode</td>
                                                                                        <td class="table-item2">: <strong><?= $address->pincode ?></strong></td>
                                                                                        </strong></td>
                                                                                    </tr>
                                                                                
                                                                                </table>

                                                                            </td>
                                                                        </tr>
                                                                        
                                                                    </table>
                                                                </td>

                                                                <?php
                                                                            $count++;
                                                                            if($count == 2): 
                                                                ?>
                                                                <td class="table-item<?=$count; ?>"></td>
                                                                <?php
                                                                            $count++;
                                                                            endif;

                                                                        endforeach;
                                                                    endif;
                                                                ?>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    
                                                </tr>
                                            </table>
                                            <table cellpadding="0" cellspacing="0" class="section section__v1 <?= empty($disableClass) ? 'd-none' : ''; ?>">
                                                <tbody><tr>
                                                        <td class="fullwithline">

                                                            <table cellpadding="0" cellspacing="0" class="dataview dataview__v8">
                                                                <tbody>
                                                                    <tr>
                                                                        <th colspan="4" class="dataview-head pfs15 bg-clrv1">Quaification Details (Step 2)
                                                                            <a href="<?= Url::toRoute(['other-details', ]) ?>">
                                                                                <span class="edit-bt small green button  <?=$hideClass ?>">Edit</span>
                                                                            </a>

                                                                        </th>
                                                                    </tr>
                                                                    <?php

                                                                    if(!empty($memberQualifications)) :
                                                                        foreach($memberQualifications as $qualification) :
                                                                    ?>
                                                                    <tr class="js-noOfStudents">
                                                                    
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">Board/University</td>
                                                                                        <td class="table-item2">: <strong><?=$universityArr[$qualification['board_university_id']] ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">Qualification Degree </td>
                                                                                        <td class="table-item2">: <strong><?= $degreeArr[$qualification['qualification_degree_id']] ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">Division </td>
                                                                                        <td class="table-item2">: <strong><?= $qualification['division'] ? MemberQualification::getDivisionDropdown()[$qualification['division']] : 'Nil' ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">Subjects</td>
                                                                                        <td class="table-item2">: <strong><?= $qualification['subject'] ? $qualification['subject'] : 'Nil' ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        


                                                                    </tr>
                                                                    <?php
                                                                        endforeach;
                                                                    endif;
                                                                    ?>

                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table cellpadding="0" cellspacing="0" class="section section__v1 <?= empty($disableClass) ? 'd-none' : ''; ?>">
                                                <tbody><tr>
                                                        <td class="fullwithline">

                                                            <table cellpadding="0" cellspacing="0" class="dataview dataview__v8">
                                                                <tbody>
                                                                    <tr>
                                                                        <th colspan="4" class="dataview-head pfs15 bg-clrv1">Employment Details (Step 2)
                                                                            <a href="<?= Url::toRoute(['other-details', ]) ?>">
                                                                                <span class="edit-bt small green button <?=$hideClass ?>">Edit</span>
                                                                            </a>

                                                                        </th>
                                                                    </tr>
                                                                    <?php

                                                                    if(!empty($memberEmployments)) :
                                                                        foreach($memberEmployments as $employment) :
                                                                    ?>
                                                                    <tr class="js-noOfStudents">
                                                                    
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">Office Name</td>
                                                                                        <td class="table-item2">: <strong><?=$employment['office_name'] ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">Designation </td>
                                                                                        <td class="table-item2">: <strong><?= $employment['designation'] ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">Start Date </td>
                                                                                        <td class="table-item2">: <strong><?= $employment['start_date'] ? $employment['start_date'] : 'Nil' ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        <td class="table-item2 girls">
                                                                            <table cellpadding="0" cellspacing="0" class="datawithlable datawithlable__v4">
                                                                                <tbody><tr>
                                                                                        <td class="table-item1">End Date</td>
                                                                                        <td class="table-item2">: <strong><?= $employment['end_date'] ? $employment['end_date'] : 'Nil' ?></strong></td>
                                                                                    </tr>

                                                                                </tbody></table>
                                                                        </td>
                                                                        


                                                                    </tr>
                                                                    <?php
                                                                        endforeach;
                                                                    endif;
                                                                    ?>

                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                                      

                                            <table cellpadding="0" cellspacing="0" class="section section__v1">
                                                <tbody><tr>
                                                        <td class="fullwithline">

                                                            <table cellpadding="0" cellspacing="0" class="dataview dataview__v5">
                                                                <tbody><tr>
                                                                        <th colspan="" class="dataview-head pfs15 bg-clrv1">Documents (Step 3)
                                                                            <a href="<?= Url::toRoute(['upload-document']) ?>">
                                                                                <span class="edit-bt small green button <?=$hideClass ?>">Edit</span>
                                                                            </a>

                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="table-item1">

                                                                            <table cellpadding="0" cellspacing="0" class="mediawrap mediawrap__v2">
                                                                                <tbody><tr>
                                                                                        <?php if (!empty($documents)):$i = 0; ?>
                                                                                            <?php foreach ($documents as $uploadedDocument): $i++; ?>
                                                                                        
                                                                                                <td class="table-item"><table cellpadding="0" cellspacing="0">
                                                                                                        <tbody>
                                                                                                            <tr>
                                                                                                                <td class="images-item1">
                                                                                                                    <figure data-fancybox="gallery" href="<?= $uploadedDocument['cdnPath'] ?>">
                                                                                                                        <img src="<?= $uploadedDocument['cdnPath'] ?>" alt="img" class="u-image">
                                                                                                                        
                                                                                                                    </figure>
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="images-item2"><?= MemberDocument::getTypeName($uploadedDocument['type']) ?></td>
                                                                                                            </tr>
                                                                                                        </tbody>
                                                                                                    </table></td>
                                                                                                <?php if ($i % 4 == 0) : ?>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                <?php endif; ?>
                                                                                            <?php endforeach; ?>
                                                                                        <?php endif; ?>

                                                                                    </tr>
                                                                                </tbody></table>



                                                                        </td>
                                                                    </tr>
                                                                </tbody></table>


                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
  

                                                    <?php if (empty($disableClassP1) && $model->form_step != MemberForm::FORM_STEP_4): ?>
                                                        <div class="row">
                                                            <div class="col-12">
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
                                                    <?php endif; ?>
                                                    <?= $form->field($model, 'email_verified')->hiddenInput()->label(false); ?>
                                                    <?= $form->field($model, 'mobile_verified')->hiddenInput()->label(false); ?>

                                                <?php if (empty($disableClassP1) && !empty($disableClass)): ?>
                                                        <?= Html::submitButton(' Submit', ['class' => 'app-button app-button--contained-blue  u-uppercase', 'id' => 'submitButton']) ?>
                                                <?php endif; ?> 
                                                    </div>

                                            </td>
                                        </tr>
                                    </tbody></table>

                            </div>



                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!--Body content section end-->
        <div class="modal modal__wrapper fade" id="cropImageModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true"></div>                                                        

    </div>
</body>

<?php ActiveForm::end(); ?>