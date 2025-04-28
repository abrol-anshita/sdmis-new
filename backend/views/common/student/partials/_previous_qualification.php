<?php if(!empty($model->previous_roll_number)
        && !empty($model->previous_year_of_passing)):?>
<div class="clearfix"></div>
<div class="u-generic__box design2 cmt-15">
    <div class="adm-c-readOnly__screen design1">
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Previous Qualification Details
                </div>
                </div>
            </div>
        </div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
                    <div class="adm-c-tableGrid__wrapper">
                        <div class="adm-c-tableGrid__container">
                            <div class="adm-c-tableGrid__box table-responsive withScroll">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Board Name</th>
                                        <th>Year</th>
                                        <th>Enrollment Number</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= isset($model->previousBoard) ? $model->previousBoard->name : NULL ?></td>
                                            <td><?= $model->previous_year_of_passing ?></td>
                                            <td><?= $model->previous_roll_number ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
    </div>
</div>
<?php endif;?>