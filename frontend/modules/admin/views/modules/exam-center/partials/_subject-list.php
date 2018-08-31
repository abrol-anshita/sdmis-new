<!-- Begin list of courses view -->
<div class="white__bg">
    <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
            <div class="is__review-container">
                <div class="is__review-section">
                    <div class="is__review-section--title"><span class="text"><?= $examCenterModel['name'].'-'.$examCenterModel['code'] ?> (List of Subjects)</span></div>
                    <ul class="is__review-section__list--d2">
                    <?php if (isset($exams) && !empty($exams)): ?>
                        <?php
                        $total = 0;
                        foreach ($exams as $exam):
                            $total += $exam['count'];
                        endforeach;
                        ?>
                            <li>
                                <span>Total Count</span>
                                <span></span>
                                <span><?= $total ?></span>
                            </li>
                            <?php foreach ($exams as $exam): ?>
                                <li>
                                    <span><?= $exam['courseName'] ?></span>
                                    <span><?= $exam['name'] ?>(<?= $exam['subject_code'] ?>)</span>
                                    <span><?= $exam['count'] ?></span>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?> 
                                <li class="text-center no-data"><span>No Exam found.</span></li>
                        <?php endif;?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End list of courses view -->