<?php
$this->title = "Result Correction Status Wise Number of Result Correction Requests";
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title">Result Correction Status Wise Number of Result Correction Requests</h1>
                <div class="filters">
                </div>
                <div class="table-responsive withFixHeight">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>Request Status</th>
                                <th>AB in Theory</th>
                                <th>Practical marks not included</th>
                                <th>TMA/Internal marks not included</th>
                                <th>TOC subjects not included</th>
                                <th>Grand Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($records)):
                               
                                foreach ($records as $key => $record):
                                    //echo "<pre>";print_r($records);exit;
                                    ?>
                                    <tr>
                                        <td><?= $record['request_status']; ?></td>
                                         <td><?= $record['Marked_Absent_In_Theory']; ?></td>
                                        <td><?= $record['Practical_Marks_Not_Included_in_Result']; ?></td>
                                        <td><?= $record['TMA_Internal_Marks_Not_Included_in_Result']; ?></td>
                                        <td><?= $record['TOC_Subjects_Not_Included_in_Result']; ?></td>
                                       
                                        <?php $grandtotal = $record['Practical_Marks_Not_Included_in_Result'] + $record['TMA_Internal_Marks_Not_Included_in_Result']+$record['TOC_Subjects_Not_Included_in_Result']+$record['Marked_Absent_In_Theory']; ?>
                                        <td><?= $grandtotal; ?></td> 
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


