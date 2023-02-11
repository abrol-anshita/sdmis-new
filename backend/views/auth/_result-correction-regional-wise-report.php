<?php
$this->title = "Regional Centre wise request correction wise number of Result correction requests";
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
                                <th>RC Name</th>
                                <th>Correction Status</th>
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
                                        <td><?= $record['region']; ?></td>
                                        <td><?= $record['request_status']; ?></td>
                                        <td><?= $record['Practical_Marks_Not_Included_in_Result']; ?></td>
                                        <td><?= $record['TMA_Internal_Marks_Not_Included_in_Result']; ?></td>
                                        <td><?= $record['TOC_Subjects_Not_Included_in_Result']; ?></td>
                                        <td><?= $record['Marked_Absent_In_Theory']; ?></td>
                                        
                                    </tr>
                                    <?php
                                endforeach; ?>                      
                            <?php endif;
                            ?>
                             <tr class="total-highlight">
                                <td align="center" colspan="2">TOTAL</td>
                                <td align="right"><?php ?></td>
                                <td align="right"></td>
                                <td align="right"></td>
                                <td align="right"></td>
                            </tr>       
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


