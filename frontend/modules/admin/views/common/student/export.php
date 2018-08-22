
<?php

$this->registerJs('CommonStudentController.exportData()');
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <div class="table__structure table__structure-scrollable">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="reference_no"> <span>Reference Number</span></label></td>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="enrollment_no"> <span>Enrollment Number</span></label></td>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="name"> <span>Name</span></label></td>
                            </tr>
                            <tr>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="stream_code"> <span>Stream</span></label></td>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="course_code"> <span>Course</span></label></td>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="medium_code"> <span>Medium</span></label></td>
                            </tr>
                            <tr>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="application_staus"> <span>Status</span></label></td>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="state_code"> <span>State</span></label></td>
                                <td><label><input type="checkbox" class="export--options" name="export[option]" value="created_on"> <span>Date</span></label></td>
                            </tr>
                        </tbody>
                    </table>
                </div>  
            </div>
            <div class="col-md-12 col-sm-12 col-xs-12">
                <button class="button grey small pull-right exportBtn">Export</button>
            </div>
        </div>
    </div> 
</div>
