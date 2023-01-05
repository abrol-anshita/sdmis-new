<div id="resultcorrectionModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-bell"></i> Assign Result Correction To User</h4>
            </div>
            <div class="modal-body">
                <?php  
                    $params = [
                            'roleId' => array('43','44','45')
                        ];
                    $UserModel = common\models\User::getUserDropdown($params); 
                ?>
                Select User : <select id="assignuser" name='userselect' class = "userid">
                    <?php echo "<option value=''>Select User</option>"; 
                    foreach ($UserModel as $key => $value) {
                    echo "<option value='" . $key . "'>" . $value . "</option>";
                    }
                   ?>
                </select>
                <p class="notyMessage">Choose a reason for disapprove this document.</p>
                <div class="form-group">
                    <textarea class="form-control comments" placeholder="Comments..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
                <button type="button" class="button blue small confirmMessage">Confirm</button>
            </div>
        </div>
    </div>
</div>