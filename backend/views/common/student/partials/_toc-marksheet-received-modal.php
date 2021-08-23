<?php
use yii\helpers\Html;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TMAStudentPerviousSubjectForm',
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
]);

?>

<div id="marksheetReceivedModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Marksheet Received </h4>
        </div>
        <div class="modal-body">
            <div class="is__review-section--title"><span class="text"></span></div> 
            <div class="table__structure">
                <div class="">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
              
                            <tr>
                                <td> <?=
                                        $form->field($model,'marksheet_received', [
                                            'template' => "{label}\n{input}\n{hint}\n{error}",
                                        ])
                                        ->dropDownList([common\models\Student::MARSHEET_RECEIVED_YES => 'Received', common\models\Student::MARSHEET_RECEIVED_NO => 'Not Received'], ['class' => 'chzn-select',  'id' => 'marksheetStatus']
                                        )->label(FALSE);
                                ?></td>
                                <td>
                                   <?=
                                        $form->field($model, 'comment',[
                                            'template' => "{label}\n{input}\n{hint}\n{error}",
                                        ])
                                        ->textarea(['id' => 'marksheetComment'])
                                        ->label(FALSE);
                                ?>
                                </td>
                               
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary marksheetSelectToc">Submit</button>
        </div>
    </div>
</div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>