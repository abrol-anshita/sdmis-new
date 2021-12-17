
<?php
$this->title = "PCP Schedule";
$this->registerJs('PcpController.createBatch();');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <div class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable table__structure__additioanl-design">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title has-padding-bottom-10 has-padding-top-10">Students Count</div>
                                </div>
                            </div>
                            <div class="grid-view">
                                <div class="table-responsive scrolling noFix">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Study Center Code</th>
                                                <th>Course</th>
                                                <th>Subject Code</th>
                                                <th>Subject Name</th>
                                                <th>Total Students</th>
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
                                                        <a class="createBatchClass button blue small" data-url="<?= $url ?>" href="javascript:;" title="Create Batch">Create Batch</a>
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
    </section>
</div>
<div id="ShowModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>