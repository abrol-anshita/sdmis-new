<?php 
use ai\models\form\RegistrationForm;
?>
<div class="row">
    <div class="col-lg-12">
        <div class="is__steps">
            <ul>
                <li class="selected">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-files-o"></i></span>
                        <span class="is__steps--title">Basic Details</span>
                        <span class="is__steps--abbr">BD</span>
                    </a>
                </li>
                <!--<li class="">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-map-marker"></i></span>
                        <span class="is__steps--title">School Details</span>
                        <span class="is__steps--abbr">SD</span>
                    </a>
                </li>-->
                <li class="<?= ($model->form_step >= RegistrationForm::FORM_STEP_2) ? 'selected' : ''?>">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-columns"></i></span>
                        <span class="is__steps--title">Other Details</span>
                        <span class="is__steps--abbr">OD</span>
                    </a>
                </li>
                <li class="<?= ($model->form_step >= RegistrationForm::FORM_STEP_3) ? 'selected' : ''?>">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-book"></i></span>
                        <span class="is__steps--title">Trust/Society Details</span>
                        <span class="is__steps--abbr">TSD</span>
                    </a>
                </li>
                <li class="<?= ($model->form_step >= RegistrationForm::FORM_STEP_4) ? 'selected' : ''?>">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-file"></i></span>
                        <span class="is__steps--title">Bank Details</span>
                        <span class="is__steps--abbr">BD</span>
                    </a>
                </li>
                <li class="<?= ($model->form_step >= RegistrationForm::FORM_STEP_5) ? 'selected' : ''?>">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-file"></i></span>
                        <span class="is__steps--title">Document Upload</span>
                        <span class="is__steps--abbr">DU</span>
                    </a>
                </li>
                <li class="<?= ($model->form_step >= RegistrationForm::FORM_STEP_6) ? 'selected' : ''?>">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-eye"></i></span>
                        <span class="is__steps--title">Review</span>
                        <span class="is__steps--abbr">RV</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>