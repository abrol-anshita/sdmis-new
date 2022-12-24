<?php $studentFee = common\models\StudentFee::findById($model->student_fees_id); 
 ?>
<div class="clearfix"></div>



<div class="adm-c-readOnly__screen design1">
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Fee Details</div>
                </div>
            </div>
        </div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
                    <div class="adm-c-tableGrid__wrapper">
                        <div class="adm-c-tableGrid__container">
                            <div class="adm-c-tableGrid__box table-responsive withScroll">
                                <table class="table">
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Payment Status</th>
                                        <th>Amount</th>
                                    
                                    </tr>
                                    </thead>
                                    <tbody>
                                     <?php
                                     if (!empty($studentFee)):?>
                                    <tr>
                                        <td><?= common\models\StudentFee::otherFeeComponentName($studentFee['module']) ?></td>
                                        <td>  <?= ($studentFee['status'] == common\models\StudentFee::STATUS_PAID) ? '<span class="btn btn-flat btn-success mb-3">Paid</span>' :   '<span class="btn btn-flat btn-danger mb-3">Pending</span>';?></td>
                                        <td><?= $studentFee['total_fee'] ?></td>
                                    
                                    </tr>
                                  
                                <?php else: ?> 
                                    <tr><td colspan="3">No Fee details Found.</td></tr>
                                <?php endif; ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
    </div>


