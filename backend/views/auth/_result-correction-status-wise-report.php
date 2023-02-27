<?php
$this->title = "Result Correction Status Wise Number of Result Correction Requests";
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title">Result Correction Status Wise Number of Result Correction Requests</h1>
                <div class="filters">
                    <?= $this->render('partials/_rc_status_search-form', ['model' => $model])?>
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
                            $totalAbsent = $totalPractical = $totalTma = $totalToc = 0;
                            if (!empty($records)):
                               
                                foreach ($records as $key => $record):
                                    //echo "<pre>";print_r($records);exit;
                                     $totalAbsent += $record['Marked_Absent_In_Theory'];
                                     $totalPractical += $record['Practical_Marks_Not_Included_in_Result'];
                                     $totalTma += $record['TMA_Internal_Marks_Not_Included_in_Result'];
                                     $totalToc += $record['TOC_Subjects_Not_Included_in_Result'];
                                    ?>
                                    <tr>
                                        <td align="center"><?= $record['request_status']; ?></td>
                                        <td align="right"><?= $record['Marked_Absent_In_Theory']; ?></td>
                                        <td align="right"><?= $record['Practical_Marks_Not_Included_in_Result']; ?></td>
                                        <td align="right"><?= $record['TMA_Internal_Marks_Not_Included_in_Result']; ?></td>
                                        <td align="right"><?= $record['TOC_Subjects_Not_Included_in_Result']; ?></td>                      
                                        <?php $grandtotal = $record['Practical_Marks_Not_Included_in_Result'] + $record['TMA_Internal_Marks_Not_Included_in_Result']+$record['TOC_Subjects_Not_Included_in_Result']+$record['Marked_Absent_In_Theory']; ?>
                                        <td align="right"><?= $grandtotal; ?></td>
                                    </tr>
                                    <?php
                                endforeach; ?>                      
                            <?php endif;
                            ?>
                                    <tr class="total-highlight">
                                <td align="center">TOTAL</td>
                                <td align="right"><?= $totalAbsent; ?></td>
                                <td align="right"><?= $totalPractical; ?></td>
                                <td align="right"><?= $totalTma ?></td>
                                <td align="right"><?= $totalToc; ?></td>
                            </tr> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


