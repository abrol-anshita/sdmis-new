 <?php if(in_array($model->eservice_id, array(common\models\Eservice::ADD_TOC) )): ?>
                <?php $metadata = json_decode($model->comments); ?>
             <div class="clearfix"></div>
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">TOC Details</td>
                </tr>
            </table>
            <ul class="is__review-section__list">
                <?php if (isset($metadata->previous_board) && !empty($metadata->previous_board)): ?>
                <li>
                    <span class="is__review-section__list--field">Previous Board</span>
                    <span class="is__review-section__list--detail"><?php echo common\models\Board::getName($metadata->previous_board); ?></span>
                </li>
                <?php endif; ?>
                <?php if (isset($metadata->previous_passing_year) && !empty($metadata->previous_passing_year)): ?>
                <li>
                    <span class="is__review-section__list--field">Previous Passing Year</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_passing_year ?></span>
                </li>
                <?php endif; ?>
                <?php if (isset($metadata->previous_roll_number) && !empty($metadata->previous_roll_number)): ?>
                <li>
                    <span class="is__review-section__list--field">Previous Roll No</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_roll_number ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->previous_subject) && !empty($metadata->previous_subject)): ?>
                <li>
                    <span class="is__review-section__list--field">Subject</span>
                    <span class="is__review-section__list--detail"><?= common\models\Subject::getName($metadata->previous_subject) ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->previous_theory) && !empty($metadata->previous_theory)): ?>
                <li>
                    <span class="is__review-section__list--field">Theory Marks</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_theory ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->previous_practical) && !empty($metadata->previous_practical)): ?>
                <li>
                    <span class="is__review-section__list--field">Practical Marks</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_practical; ?></span>
                </li>
                <?php endif; ?>
            </ul>
          <?php endif ; ?>