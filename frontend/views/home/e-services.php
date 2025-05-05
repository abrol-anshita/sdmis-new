<?php
$this->title = 'Student Eservices';
?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <?= $this->render('partials/_dashboard-header.php', ['eservice']); ?>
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
                                                            <th>Eservice Categories</th>
                                                            <th>Charges(Rupees)</th>
                                                            <th></th> 
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($eservices as $eservice): ?>
                                                            <tr>
                                                                <td><?= $eservice['title']; ?></td>
                                                                <td><?= number_format($eservice['fee'], 2); ?></td>
                                                                <td>
                                                                    <div class="is__button__container--right">
                                                                        <?php
                                                                        if ($eservice['id'] == common\models\Eservice::REMOVE_TOC) {
                                                                            $url = "/eservice/remove-toc?guid=" . $eservice['guid'];
                                                                        }
                                                                        if ($eservice['id'] == common\models\Eservice::REMOVE_SUBJECT) {
                                                                            $url = "/eservice/remove-subject?guid=" . $eservice['guid'];
                                                                        }
                                                                        if ($eservice['id'] == common\models\Eservice::CHANGE_PART_ADMISSION) {
                                                                            $url = "/eservice/change-part-admission?guid=" . $eservice['guid'];
                                                                        }
                                                                        if ($eservice['id'] == common\models\Eservice::ADD_SUBJECT) {
                                                                            $url = "/eservice/add-subject?guid=" . $eservice['guid'];
                                                                        }
                                                                        if ($eservice['id'] == common\models\Eservice::CHANGE_SUBJECT) {
                                                                            $url = "/eservice/change-subject?guid=" . $eservice['guid'];
                                                                        }
                                                                        if ($eservice['id'] == common\models\Eservice::ADD_TOC) {
                                                                            $url = "/eservice/add-toc?guid=" . $eservice['guid'];
                                                                        }
                                                                        if ($eservice['id'] == common\models\Eservice::IDENTITY_CARD) {
                                                                            $url = "/eservice/duplicate-id-card?guid=" . $eservice['guid'];
                                                                        }
                                                                        if (in_array($eservice['id'], array(common\models\Eservice::CHANGE_PERMANENT_ADDRESS, common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS))) {
                                                                            $url = "/eservice/change-address?guid=" . $eservice['guid'];
                                                                        }
                                                                        else if (in_array($eservice['id'], [common\models\Eservice::NAME_CORRECTION,
                                                                                    common\models\Eservice::NAME_CHANGE,
                                                                                    common\models\Eservice::FATHER_NAME_CORRECTION,
                                                                                    common\models\Eservice::FATHER_NAME_CHANGE,
                                                                                    common\models\Eservice::MOTHER_NAME_CORRECTION,
                                                                                    common\models\Eservice::MOTHER_NAME_CHANGE,
                                                                                    common\models\Eservice::GUARDIAN_NAME_CHANGE,
                                                                                    common\models\Eservice::GUARDIAN_NAME_CORRECTION,
                                                                                    
                                                                            ])) {
                                                                            $url = "/eservice/update-details?guid=" . $eservice['guid'];
                                                                        }
                                                                        else if (in_array($eservice['id'], [common\models\Eservice::RELIGION_CHANGE,
                                                                                    common\models\Eservice::PREV_QUALIFICATION_CHANGE,
                                                                                    common\models\Eservice::STUDY_MEDIUM_CHANGE,
                                                                                    common\models\Eservice::SOCIAL_CATEGORY_CHANGE,
                                                                                    common\models\Eservice::DISABILITY_CHANGE,
                                                                                    common\models\Eservice::GENDER_CHANGE,
                                                                                    common\models\Eservice::X_PASSING_YEAR_CHANGE
                                                                                ])) {
                                                                            $url = "/eservice/other-details-change?guid=" . $eservice['guid'];
                                                                        }
                                                                        else if ($eservice['id'] == common\models\Eservice::STUDY_CENTER_CHANGE) {
                                                                            $url = "/eservice/change-study-center?guid=" . $eservice['guid'];
                                                                        }
                                                                        else if ($eservice['id'] == common\models\Eservice::PHOTOGRAPH_CHANGE) {
                                                                            $url = "/eservice/photograph-change?guid=" . $eservice['guid'];
                                                                        }
                                                                        else if (in_array($eservice['id'], [common\models\Eservice::DOB_CORRECTION, common\models\Eservice::DOB_CHANGE])) {
                                                                            $url = "/eservice/update-dob?guid=" . $eservice['guid'];
                                                                        }
                                                                        else if (in_array($eservice['id'], [common\models\Eservice::IDENTITY_CARD,
                                                                                    common\models\Eservice::PASS_CERTIFICATE,
                                                                                    common\models\Eservice::MIGRATION_CERTIFICATE,
                                                                                    common\models\Eservice::MARK_SHEET,
                                                                                    common\models\Eservice::PROVISIONAL_CERTIFICATE,
                                                                                ])) {
                                                                            $url = "/eservice/duplicate-document?guid=" . $eservice['guid'];
                                                                        }
                                                                        ?>
                                                                        <a href="<?= yii\helpers\Url::toRoute($url) ?>" class="button  button--small blue">Apply</a>
                                                                    </div>
                                                                </td> 
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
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
</div> 


