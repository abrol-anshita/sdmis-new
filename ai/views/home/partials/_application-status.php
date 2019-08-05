<?php
$this->title = 'Accreditation System';

use yii\helpers\Url;
use common\models\CenterRegistration;
?>
<?= $this->render('_navigation.php'); ?>
<div class="clearfix"></div> 

<div class="page-bodySection">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="is__list-section">
                    <div class="is__section-head d2"><span class="fa fa-list-alt"></span>Registration Status</div>
                    <div class="is__review-container">
                        <div class="is__button__container">
                            <a id="state-reset" class="button button--right-res-full button--small button--radius blue" name="button" href="/">Back</a>                    </div>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Basic Details</span></div>
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Application No</span>
                                    <span class="is__review-section__list--detail"><?= $centreModel['application_no'] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Application Status</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\CenterRegistrationActivity::getApplicationStatusName($centreData['applicationStatus']) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Category</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getCategoryName($centreModel['category']) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Type</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getTypeName($centreModel['special_category']) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Level of school</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getLevelOfSchoolName($centreModel['school_level']) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Gender</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getGenderName($centreModel['gender']) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">With Science</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getSelectOption($centreModel['is_science']) ?></span>
                                </li>
                            </ul>    
                        </div>

                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">School Details</span></div>
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Name of the School</span>
                                    <span class="is__review-section__list--detail"><?= $centreModel['name'] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Name of the Principal (as coordinator)</span>
                                    <span class="is__review-section__list--detail"><?= $centreModel['principal_name']; ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Name of the Vice Principal (as coordinator)</span>
                                    <span class="is__review-section__list--detail"><?= $centreModel['viceprincipal_name'] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Name of the Second signatory (Vice Principal/PGT)</span>
                                    <span class="is__review-section__list--detail"><?= $centreModel['coordinator_name'] ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Mobile Number</span>
                                    <span class="is__review-section__list--detail"><?= !empty($centreModel['mobile_no']) ? \components\Helper::mask($centreModel['mobile_no'], 0, 7) : '' ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Email</span>
                                    <span class="is__review-section__list--detail">
                                        <?php
                                        $email = $centreModel['email'];
                                        if (!empty($email)) {
                                            $emailArr = explode('@', $email);
                                            $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                                            echo $maskData . '@' . $emailArr[1];
                                        }
                                        ?>
                                    </span>
                                </li>
                            </ul>    
                        </div>

                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Transaction ID</th>
                                                <th>PayU ID</th>
                                                <th>Module</th>
                                                <th>Bank</th>
                                                <th>Amount</th>
                                                <th>Mode</th>
                                                <th>Status</th>
                                                <th>Consumed</th>
                                                <th>Transaction Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($transaction as $key => $value): ?>
                                            <tr class="<?= $value['status'] == \common\models\OtherTransaction::TYPE_STATUS_PAID ? 'bg-success' : '' ?>">
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $value['transaction_id']; ?></td>
                                                    <td><?= $value['gateway_id']; ?></td>
                                                    <td><?= $value['module']; ?></td>
                                                    <td><?= $value['type'] ?></td>
                                                    <td><?= $value['amount'] ?></td>
                                                    <td><?= $value['payment_mode'] ?></td>
                                                    <td><?= $value['status'] ?></td>
                                                    <td><?= $value['is_consumed'] == 1 ? 'Yes' : 'No' ?></td>
                                                    <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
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


