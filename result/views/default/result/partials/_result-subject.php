<?php
$params = [
    'selectCols' => ['result_subject.*', 'subject.name', 'subject.code'],
    'joinSubject' => 'innerJoin',
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
];
$resultSubjectModel = \result\models\ResultSubject::findByResultId($result['id'], $params);
?>

<div class="is__review-section--title"><span class="text">Subject(s)</span></div> 
<div class="table__structure">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>SUBJECT</th>
                    <th>TM</th>
                    <th>PM</th>
                    <th>TMA</th>
                    <th>TOT</th>
                    <th>FINAL</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($resultSubjectModel)): ?>
                    <?php
                    $i = 1;
                    foreach ($resultSubjectModel as $subject):
                        ?> 
                        <tr>
                            
                            <td><?= $subject['name'] ?> (<?= $subject['code'] ?>)</td>
                            <td><?= $subject['theory_marks'] ?></td>
                            <td><?= $subject['practical_marks'] ?></td>
                            <td><?= $subject['tma_marks'] ?></td>
                            <td><?= $subject['total_marks'] ?></td>
                            <td><span class="badge <?= ($subject['is_result'] == \result\models\ResultSubject::PASS) ? 'badge-success': 'badge-danger' ?>"><?= \result\models\ResultSubject::getResultOutcome($subject['is_result']) ?></td>
                        </tr>
                        <?php
                        $i++;
                    endforeach;
                    ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No Subject(s) found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>