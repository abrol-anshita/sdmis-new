<?php if(!empty($model->previous_roll_number)
        && !empty($model->previous_year_of_passing)):?>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Previous Qualification Details</span></div> 
<div class="table__structure">
    <div class="table-responsive">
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
                    <td><?= $model->previousBoard->name ?></td>
                    <td><?= $model->previous_year_of_passing ?></td>
                    <td><?= $model->previous_roll_number ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php endif;?>