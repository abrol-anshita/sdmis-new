<?php
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\Student;


$this->title = 'Registration for April 2019 Examination';
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper static__inner">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head text-center">Registration for April 2019 Examination</div>
                                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                                    <div class="inner__wrapper__main">
                                        <div class="login__content is__form mt-5 mb-5">

                                            <h3 class="login__content-form-title">Enter Your 12 digit Enrolment No.</h3> 
                                            <?=
                                                    $form->field($model, 'enrolment_no', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='first-name'></span> , Middle Name: <span id='middle-name'></span>, Last Name: <span id='last-name'></span></span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group '],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Enter Enrollment No'])
                                                    ->label('<span class="is__form__label--title">Enrollment No</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>         
                                            <div class="is__button__container">
                                                <button onClick="window.location.reload()" type="reset" class="button button--right-res-full button--small button--radius blue" name="reset-button" href="">Reset</button>            
                                                <button type="submit" class="button blue button--small button--block button--radius" name="login-button">Submit</button>        
                                            </div>
                                            <div class="form-group section__inline mt-4"> 
                                                <a href="/registration/check-admission-status">Click here to check Enrolment No</a>        </div>
                                            </div>
                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Dates</strong></td>  
                                                        <td><strong>Fee</strong></td>  
                                                        <td><strong>Late fee</strong></td> 
                                                    </tr> 
                                                    <tr>
                                                        <td>20st Nov 2018 to 20th Dec. 2018</td>
                                                        <td rowspan="3">Rs. 250/- per Subject for Theory <br><br> Rs. 120/- per Subject for Practical</td>
                                                        <td>Without Late fees</td> 
                                                    </tr> 
                                                    <tr>
                                                        <td>21st Dec. 2018 to 31st Dec. 2018</td> 
                                                        <td>With Late Fee of Rs. 100/- per subject</td> 
                                                    </tr> 
                                                    <tr>
                                                        <td>01st Jan. 2019 to 10th Jan. 2019</td> 
                                                        <td>With consolidated late fee of Rs. 1500/-</td> 
                                                    </tr> 
                                                </tbody>
                                            </table>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>