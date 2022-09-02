<div class="adm-c-mainContainer">
    
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            
            <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder flash_message-ajax">
                

                <div class="adm-c-readOnly__screen design1">
                    <div class="adm-c-sectionHeader design4">
                        <div class="adm-c-sectionHeader__container">
                            <div class="adm-c-sectionHeader__label">
                                <div class="adm-c-sectionHeader__label__title fs16__medium"><?= $examCenterModel['name'].'-'.$examCenterModel['code'] ?> (List of Subjects)</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="adm-c-tableGrid__wrapper">
                    <div class="adm-c-tableGrid__container">
                        <div class="adm-c-tableGrid__box table-responsive withScroll">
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
     </section>
</div>