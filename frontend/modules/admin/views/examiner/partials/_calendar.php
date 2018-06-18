<div class="is__calendar">
    <div class="row">
        <?php
        $i = 0;
        foreach ($dateList as $date) {
            $pagination = $i == 0 ? FALSE : TRUE;
            $list = explode('-', $date);
            echo '<div class="col-xs-12 col-md-12 col-lg-6">';
            echo (new \components\Calendar)->build($list[0], $list[1], 'examinerDashboard', $subjects, [], $pagination);
            echo '</div>';
            $i++;
        }
        ?>
    </div>
</div>
<!-- Begin list of courses view -->
<div class="white__bg">
    <div class="row">
        <?php if (isset($courseSubjects) && !empty($courseSubjects)): ?>
            <?php foreach ($courseSubjects as $course => $courseSubject): ?>
                <div class="col-xs-12 col-md-6 col-lg-6">
                    <div class="is__review-container">
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">List of courses for <?= ($course == '1') ? 'Secondary' : 'Senior Secondary' ?></span></div>
                            <ul class="is__review-section__list--d2">
                                <?php foreach ($courseSubject as $subject): ?>
                                    <li>
                                        <span><?= $subject['code'] ?></span>
                                        <span><?= ucfirst($subject['name']) ?></span>
                                        <span><?= date('d F Y', strtotime($subject['date'])) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</div>
<!-- End list of courses view -->