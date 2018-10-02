<?php foreach ($examOnDemandModel as $key => $record): ?>

    <tr>
        <td align="center" style="width:5%;   font-size:10pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= (++$offset) ?></td>
        <td align="left" style=" width:15%; border-top: solid 0.264583333mm #000000; font-size:10pt; font-weight:bold; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= strtoupper($record->student->enrollment_no); ?></td>
        <td align="center" style=" width:20%; border-top: solid 0.264583333mm #000000; font-size:10pt;  text-align:center; padding:2mm; border-left: solid 0.264583333mm #000000; "><?= strtoupper($record->student->name); ?></td>
        <td align="center" style="width:10%; border-top: solid 0.264583333mm #000000; font-size:10pt; text-transform:uppercase;  text-align:center; padding:2mm; border-left: solid 0.264583333mm #000000; "><?= (isset($record->student->medium_code->name)) ? $record->student->medium_code->name : ''; ?></td>
        <td align="center" style="width:10%; border-top: solid 0.264583333mm #000000; font-size:10pt; text-transform:uppercase;  text-align:center; padding:2mm; border-left: solid 0.264583333mm #000000; "><?= $record->subjectCode->code; ?> <br/> <?= $record->subjectCode->name; ?></td>

        <td align="center" style="width:15%;  border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; padding:2mm;  ">
            <img src="<?= \common\models\StudentDocument::getStudentPhotoForAttendance($record->student->id, ['type' => \common\models\StudentDocument::PHOTO]) ?>" class="photograph">
        </td>

        <td align="center" style=" width:10%; border-top: solid 0.264583333mm #000000; border-left: solid 0.264583333mm #000000; padding:2mm;  "></td>

        <td align="center" style=" width:15%; border-top: solid 0.264583333mm #000000; border-left: solid 0.264583333mm #000000; padding:2mm;  "></td>

    </tr>
<?php endforeach; ?>