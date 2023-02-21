<?php
$this->title = "Result Correction User Wise Number of Result Correction Requests";
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title">Result Correction User Wise Number of Result Correction Requests</h1>
                <div class="filters">
                </div>
                <div class="table-responsive withFixHeight">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Result Correction Type</th>
                                <th>Request Date</th>
                                <th>Enrollment No.</th>
                                <th>Subject Code</th>
                                <th>Request Id</th>
                                <th>Request Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($records)):
                               
                                foreach ($records as $key => $record):
                                    //echo "<pre>";print_r($records);exit;
                                    ?>
                                    <tr>
                                        <td><?= $record['firstname'] .' '.$record['lastname']; ?></td>
                                        <td><?= $record['result_correction_type']; ?></td>
                                        <td><?= $record['request_date']; ?></td>
                                        <td><?= $record['enrollment_no']; ?></td>
                                        <td><?= $record['subject_code']; ?></td>
                                        <td><?= $record['request_id']; ?></td>
                                        <td><?= $record['request_status']; ?></td>
                                    </tr>
                                    <?php
                                endforeach; ?>                      
                            <?php endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


