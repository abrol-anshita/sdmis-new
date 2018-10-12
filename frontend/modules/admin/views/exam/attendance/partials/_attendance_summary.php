<?php foreach ($attendanceData as $key => $record): ?>
    <?php if ($key % 2 == 0): ?>
        <tr>
            <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                    <tr>
                        <td valign="top" style="width: 31%;" class="user--photo">
                            <span><?= ( ++$offset) ?></span>
                            <img src="<?= \common\models\StudentDocument::getStudentPhotoForPublicExamAttendance(['enrollmentNo' => $record->enrollment_no, 'courseCode' => $record->course_code]) ?>" class="photograph">  
                        </td>
                        <td valign="top" style="width: 69%;" class="user--data">
                            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                <tr>
                                    <td width="65" valign="top">Name : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $record->student_name ?></span></td> 
                                </tr>
                                <tr>
                                    <td height="5"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td width="65" valign="top">Enroll : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $record->enrollment_no ?></span></td> 
                                </tr>
                                <tr>
                                    <td height="5"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td width="65" valign="top">Subject : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code"><?= $record->subject_code ?></span>, <span class="subject--name"><?= $record->subjectCode->subjectCode->name ?></span></td> 
                                </tr>
                                <tr>
                                    <td height="10"><!-- blank--></td>
                                </tr>
                                <tr> 
                                    <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                </tr> 

                            </table> 
                        </td>  
                    </tr>
                </table>
            </td>
        <?php else: ?>
            <td width="2%" style=""><!-- Blank --></td>
            <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                    <tr>
                        <td valign="top" style="width: 31%;" class="user--photo">
                            <span><?= ( ++$offset) ?></span>
                            <img src="<?= \common\models\StudentDocument::getStudentPhotoForPublicExamAttendance(['enrollmentNo' => $record->enrollment_no, 'courseCode' => $record->course_code]) ?>" class="photograph">  
                        </td>
                        <td valign="top" style="width: 69%;" class="user--data">
                            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                <tr>
                                    <td width="65" valign="top">Name : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $record->student_name ?></span></td> 
                                </tr>
                                <tr>
                                    <td height="5"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td width="65" valign="top">Enroll : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $record->enrollment_no ?></span></td> 
                                </tr>
                                <tr>
                                    <td height="5"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td width="65" valign="top">Subject : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code"><?= $record->subject_code ?></span>, <span class="subject--name"><?= $record->subjectCode->subjectCode->name ?></span></td> 
                                </tr>
                                <tr>
                                    <td height="10"><!-- blank--></td>
                                </tr>
                                <tr> 
                                    <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                </tr> 

                            </table> 
                        </td>  
                    </tr>
                </table>
            </td>
        </tr>
        <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
    <?php endif; ?>
<?php endforeach; ?>