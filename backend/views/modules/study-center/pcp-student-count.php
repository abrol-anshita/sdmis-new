
<?php
$this->title = "PCP Schedule";

//echo '<pre>'; print_r($counters);die;
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-xs-12">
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($totalStudents as $record): ?>
                                                <tr>
                                                    <td><?= $record['study_center_code']; ?></td>
                                                    <td><?= $record['course']; ?></td>
                                                    <td><?= $record['subject_code']; ?></td>
                                                    <td><?= $record['name']; ?></td>
                                                    <td><?= $record['Totalstudents']; ?></td>                                                    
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
