<div class="white__bg">
    <div class="row">
        <?php if (isset($courseSubjects) && !empty($courseSubjects)): ?>
            <?php foreach ($courseSubjects as $course => $courseSubject): ?>
                <div class="col-xs-12 col-md-6 col-lg-6">
                    <div class="is__review-container">
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">List of courses for <?= ($course == '1') ? 'Secondary' : 'Senior Secondary' ?></span></div>
                            <ul class="is__review-section__list--d2">
                                <?php
                                $i = 1;
                                foreach ($courseSubject as $subject):
                                    ?>
                                    <li>
                                        <span><?= $i ?></span>
                                        <span><?= ucfirst($subject['name']) ?>-<?= $subject['code'] ?></span>
                                        <span><?= date('d F Y', strtotime($subject['date'])) ?></span>
                                    </li>
                                    <?php
                                    $i++;
                                endforeach;
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-xs-12 col-md-6 col-lg-6">
                <div class="is__review-container">
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">List of courses for Secondary</span></div>
                        <ul class="is__review-section__list--d2">
                            <li><span>No subject(s) found.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-md-6 col-lg-6">
                <div class="is__review-container">
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">List of courses for Senior Secondary</span></div>
                        <ul class="is__review-section__list--d2">
                            <li><span>No subject(s) found.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>