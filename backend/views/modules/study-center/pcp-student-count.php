<?php
use \yii\helpers\Url;

$this->title = "PCP Schedule";
$this->registerJs('PcpController.createBatch();');

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__container">
                <div class="adm-c-tableGrid__box table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Study Center Code</th>
                                <th>Course</th>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Self Students</th>
                                <th>Mapped Students</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            foreach ($totalStudents as $record): 
                                $query = 'study_center_id='.$record['study_center_id'].'&academic_year_code='.$record['academic_year_code'].'&block_code='.$record['block_code'].''
                                    . '&course_code='.$record['course_code'].'&medium_code='.$record['medium_code'].'&subject_code='.$record['subject_code'];
                                $url = '/modules/study-center/pcp-create-batch?'.$query;
                            ?>
                                <tr>
                                    <td><?= $record['study_center_code']; ?></td>
                                    <td><?= $record['course']; ?></td>
                                    <td><?= $record['subject_code']; ?></td>
                                    <td><?= $record['name']; ?></td>
                                    <td><?= $record['Totalstudents']; ?></td>
                                    <td><?= $record['mappedStudents']; ?></td>

                                    <td>
                                        <a class="createBatchClass btn btn-info pull-right small text-white" data-url="<?= $url ?>" href="javascript:;" title="Create Batch">Create Batch</a>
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
            
<div id="ShowModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>