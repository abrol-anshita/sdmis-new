<?php

use common\models\Stream;
use yii\helpers\Html;
use yii\widgets\LinkPager;
$attendanceTypes = ['Present' => 'Present','Absent' => 'Absent'];
?>

<?php if(!empty($records['recordData'])):?>
    <?php $i = $pages->offset + 1; 
    foreach($records['recordData'] as $record):
        
        // $examFaculty = \common\models\ExamPracticalFaculty::getPracticalFacultyDropdown(['joinExamPracticalFacultySubject' => 'innerJoin','subjectCode' => $record['subject_code'],'practicalCentreId' => $records['headerData']['assessment_centre_id']]);
        ?>

        <tr>
            <td width="5%"  style="text-align:center; width:5%"><?= $i++; ?></td>
            <td width="10%" style="text-align:center; width:10%"><?= $record['name']  ?></td>
            <td width="10%" style="text-align:center; width:10%"><?= $record['enrollment_no']  ?></td>
            <td width="10%" style="text-align:center; width:10%"><?= $record['reference_no']  ?></td>
            <td width="10%" style="text-align:center; width:10%"><?= $record['confirm_date']  ?></td>
            <?php if($isEditable): ?>
                <td width="15%" style="text-align:right;width:15%"><?= Html::input('number','summative_marks',($record['attendance_type'] == 'Absent') ? NULL : $record['practical_marks'],['id'=>'sumMarks-'.$record['id'],'class' => 'sum_marks update-award','min' => 0,'data-guid' => $record['guid'],'data-id' => $record['id'],'disabled' => ($record['attendance_type'] == 'Absent' || $freezeState == 1 ) ? True : False,'style'=> 'text-align:right;']) ?></td>
                <td width="10%" style="text-align:center; width:10%" id="max-marks-<?=$record['id']?>"><?=(($record['stream_code']==Stream::STREAM_1CODE)?$record['practical_max_marks']:$record['practical_max_marks']*2)?></td>
                <td width="15%" style="text-align:center; width:15%"><?= Html::dropDownList('attendance',$record['attendance_type'],$attendanceTypes,['id'=>'attendance-'.$record['id'],'class' => 'update-attendance','data-guid' => $record['guid'],'data-id' => $record['id'],'disabled' => ($freezeState == 1) ? True : False,'prompt' => 'Mark Attendance']) ?></td>
            <?php else: ?>
                <td width="15%" style="text-align:right;width:15%"><?= ($record['attendance_type'] == 'Absent') ? ' ' : $record['summative_marks'] ?></td>
                <td width="10%" style="text-align:center; width:10%" id="max-marks-<?=$record['id']?>"><?=(($record['stream_code']==Stream::STREAM_1CODE)?$record['practical_max_marks']:$record['practical_max_marks']*2)?></td>
                <td width="15%" style="text-align:center; width:15%"><?= !empty($attendanceTypes[$record['attendance_type']]) ? $attendanceTypes[$record['attendance_type']] : ''; ?></td>
            <?php endif; ?>
            
            
        </tr>

    <?php endforeach;
    else: ?>
        <tr>
            <td colspan="6" style="text-align: center"> No results found.</td>
        </tr>
<?php endif;?>   
<div class="grid__results-pagination">
    <div class="c-pagination">
        <?= LinkPager::widget(['pagination' => $pages, 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
    </div>
</div>        
                    