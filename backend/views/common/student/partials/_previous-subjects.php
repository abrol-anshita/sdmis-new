<?php
$prevSubjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentPrevSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, $prevSubjectParams);
$tocStatusList = common\models\StudentPreviousSubject::getTocStatusDropdown();
?>

<?php if(!empty($studentPrevSubjects)):?>
<div class="is__review-section--title"><span class="text">Previous Subjects</span></div> 
<div class="table__structure">
    <div class="table-responsive">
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
                            <td><?= $subject->is_transfer_of_credit ? $tocStatusList[$subject->transfer_of_credit_status] : '-'; ?></td>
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
<?php endif;?>