<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentPerviousSubjectForm',
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
]);
use yii\helpers\Html;
$prevSubjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'isToc' => common\models\StudentPreviousSubject::IS_TOC_YES
        
];
$studentPrevSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, $prevSubjectParams);
$tocStatusList = common\models\StudentPreviousSubject::getTocStatusDropdown();
?>

<?php if(!empty($studentPrevSubjects)):?>
<div id="prevSubjectsModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Mark TOC </h4>
        </div>
        <div class="modal-body">
            <div class="is__review-section--title"><span class="text">Previous Subjects</span></div> 
            <div class="table__structure">
                <div class="">
                    <table class="table">
                        <thead>
                            <tr>
                                <th> <?php  echo Html::checkBox('id_all', false, [
                                                    'class' => 'select-on-check-all',
                                                    'label' => '<span></span>',
                                                    'labelOptions' => ['class' => 'custom-checkbox']
                                            ]); ?> </th>
                                <th>Subject</th>
                                <th>TOC Status</th>
                                <th>Action</th>
                                <th>Comment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($studentPrevSubjects)): ?>
                                <?php
                                $i = 1;
                                foreach ($studentPrevSubjects as $subject):
                                    ?>
                                    <tr>
                                        <td><?php  echo Html::checkBox("subject{$i}", false, [
                                                    'class' => 'toc-subject',
                                                    'label' => '<span></span>',
                                                    'labelOptions' => ['class' => 'custom-checkbox'],
                                                    'id' =>  $subject->subject_code 
                                            ]); ?> </td>
                                        <td><?= isset($subject->subjectCode->name) ? $subject->subjectCode->name : $subject->subject_name ?>-<?= $subject->subject_code ?></td>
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
                                        <td> <?=
                                                $form->field($model, 'guid', [
                                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                                ])
                                                ->dropDownList([common\models\StudentPreviousSubject::TOC_STATUS_APPROVED => 'Approve', common\models\StudentPreviousSubject::TOC_STATUS_REJECTED => 'Reject'], ['class' => 'chzn-select', 'prompt' => 'Mark TOC']
                                                )->label(FALSE);
                                        ?></td>
                                        <td> <?=
                                                $form->field($model, 'comment',[
                                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                                ])
                                                ->textarea()
                                                ->label(FALSE);
                                            ?>
                                            
                                        </td>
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
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary markSelectedToc">Mark</button>
        </div>
    </div>
</div>
</div>

<?php endif;?>

<?php if(!empty($studentPrevSubjects)):?>
<div id="MarkTOCFeeModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Mark TOC Late Fee</h4>
        </div>
        <div class="modal-body">
            <div class="is__review-section--title"><span class="text">Previous Subjects</span></div> 
            <div class="table__structure">
                <div class="">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>TOC Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($studentPrevSubjects)): ?>
                                <?php
                                $i = 1;
                                foreach ($studentPrevSubjects as $subject):
                                    ?>
                                    <tr>
                                        <td><?= isset($subject->subjectCode->name) ? $subject->subjectCode->name : $subject->subject_name ?>-<?= $subject->subject_code ?></td>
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
                                        <?php // $subject->is_transfer_of_credit ? $tocStatusList[$subject->transfer_of_credit_status] : '-'; ?></td>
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
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary markTocLateFee">Mark Late Fee</button>
        </div>
    </div>
</div>
</div>

<?php endif;?>
<?php \yii\bootstrap\ActiveForm::end(); ?>