<div class="clearfix"></div>
 <?php if(in_array($model->eservice_id, array(common\models\Eservice::DIVYANG) )): ?>
                <?php $metadata = json_decode($model->comments);
                $genderList = \frontend\models\eservices\DivyangForm::getGender();?>
             <div class="clearfix"></div>
             <div class="is__review-section--title has-margin-top-10"><span class="text">Writer Details </span></div>
            <ul class="is__review-section__list">
                <?php if (isset($metadata->name) && !empty($metadata->name)): ?>
                <li>
                    <span class="is__review-section__list--field">Name</span>
                    <span class="is__review-section__list--detail"><?= $metadata->name ?></span>
                </li>
                <?php endif; ?>
                <?php if (isset($metadata->father_name) && !empty($metadata->father_name)): ?>
                <li>
                    <span class="is__review-section__list--field">Father Name</span>
                    <span class="is__review-section__list--detail"><?= $metadata->father_name ?></span>
                </li>
                <?php endif; ?>
                <?php if (isset($metadata->mother_name) && !empty($metadata->mother_name)): ?>
                <li>
                    <span class="is__review-section__list--field">Mother Name</span>
                    <span class="is__review-section__list--detail"><?= $metadata->mother_name ?></span>
                </li>
                <?php endif; ?>
                <?php if (isset($metadata->date_of_birth) && !empty($metadata->date_of_birth)): ?>
                <li>
                    <span class="is__review-section__list--field">Date of Birth</span>
                    <span class="is__review-section__list--detail"><?= $metadata->date_of_birth ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->gender) && !empty($metadata->gender)): ?>
                <li>
                    <span class="is__review-section__list--field">Gender</span>
                    <span class="is__review-section__list--detail"><?= $genderList[$metadata->gender] ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->academic_qualification) && !empty($metadata->academic_qualification)): ?>
                <li>
                    <span class="is__review-section__list--field">Academic Qualification</span>
                    <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($metadata->academic_qualification) ?></span>
                </li>
                <?php endif; ?>
                 
            </ul>
          <?php endif ; ?>