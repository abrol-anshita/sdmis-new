<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('EserviceController.createUpdate();');
$this->title = 'Dashboard';
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ResponseForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title"> Submit Your Response</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row"> 
                                        
                                        <div class="col-6">
                                            <?=
                                                    $form->field($model, 'is_books_received', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(Student::isBooksReceivedDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Delivery Type'])
                                                    ->label('<span class="is__form__label--title">Is Books Received</span>');
                                            ?>
                                        </div>
                                        <div class="col-6">                 
                                            <?=
                                                    $form->field($model, 'books_received_response_date', [
                                                        'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => ' is__form__label is__form__label__required']])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'dd-mm-yyyy', 'class' => 'date_of_birth form-control is__form__field'])
                                                    ->label('<label class="is__form__label">Books Received Date</label>');
                                            ?>
                                        </div>
                                        
                                        
                                    </div>  
                                </div>
                            </div>
                        </div>
                        <div class="is__accordion__paging white--bg ">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
