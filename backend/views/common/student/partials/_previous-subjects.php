<?php
$prevSubjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentPrevSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, $prevSubjectParams);
$tocStatusList = common\models\StudentPreviousSubject::getTocStatusDropdown();
?>

<?php if(!empty($studentPrevSubjects)):?>

    <div class="u-generic__box design2 cmt-15">
    <div class="adm-c-readOnly__screen design1">
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Previous Subjects</div>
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
                                            <th>#</th>
                                            <th>Subject</th>
                                            <th>TOC</th>
                                            <th>TOC Status</th>
                                            <th class="text-right">Theory Marks</th>
                                            <th class="text-right">Practical Marks</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($studentPrevSubjects)): ?>
                                            <?php
                                            $i = 1;
                                            foreach ($studentPrevSubjects as $subject):
                                                ?>
                                                <tr>
                                                    <td><?= $i ?></td>
                                                    <td><?= isset($subject->subjectCode->name) ? $subject->subjectCode->name : $subject->subject_name ?>-<?= $subject->subject_code ?></td>
                                                    <td>
                                                        <select class="toc_subject" data-studentguid="<?= $model->guid ?>" data-subjectcode="<?=$subject->subject_code ?>">
                                                            <option value="1" <?= $subject->is_transfer_of_credit ? 'selected' : '' ?>>Yes</option>
                                                            <option value="0" <?= $subject->is_transfer_of_credit ? '' : 'selected' ?>>No</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                    <?php
                                                        if(isset($subject->is_transfer_of_credit) && !empty($subject->is_transfer_of_credit)){
                                                            if(isset($tocStatusList[$subject->transfer_of_credit_status])){
                                                                echo $tocStatusList[$subject->transfer_of_credit_status];
                                                            }else{
                                                                echo '-';
                                                            }
                                                        }
                                                    ?>    
                                                    <?php //$subject->is_transfer_of_credit ? $tocStatusList[$subject->transfer_of_credit_status] : '-'; ?></td>
                                                    
                                                    <td class="text-right"><?= $subject->transfer_of_credit_thory_mark ?></td>
                                                    <td class="text-right"><?= $subject->transfer_of_credit_practical_mark ?></td>
                                                    <td class="text-right"><?= $subject->transfer_of_credit_practical_mark +  $subject->transfer_of_credit_thory_mark?></td>
                                                </tr>
                                                <?php
                                                $i++;
                                            endforeach;
                                            ?>
                                        <?php else: ?> 
                                            <tr>
                                                <td colspan="4">No previous subject(s) found.</td>
                                            </tr>
                                        <?php endif; ?>

                                    </tbody>
                                    
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
    </div>
</div>
<?php endif;?>










