<?php

use yii\helpers\Html;
use yii\helpers\Url;

?>

<!-- Begin Floating section -->
<!--<div class="floating__wrapper"> 
    <a href="/registration/check-admission-status" data-toggle="tooltip" title="Check Admission Status" class="pulse2"><span>Check Status</span></a> 
</div>-->
<!-- End Floating section --> 
<div id="container-floating"> 
    <div class="nd4 nds" data-toggle="tooltip" data-placement="top" data-original-title="e-Services">
        <a href="/registration/existing-eservice-registration" class="letter">e-Services</a>
    </div>
    <div class="nd3 nds" data-toggle="tooltip" data-placement="top" data-original-title="Results">
        <a href="https://results.nios.ac.in/" target="_blank" class="letter">Results</a>
    </div>
    <div class="nd1 nds" data-toggle="tooltip" data-placement="top" data-original-title="Admission Status">
        <a href="/registration/check-admission-status" class="letter">Status</a>
    </div> 
    <div id="floating-button">
        <p class="plus">Menu</p>
        <span class="edit">Close</span>
    </div>
</div>


<!-- Social Wrapper Begin -->
<div class="social__wrapper">
    <ul>
        <li class="home">
            <a href="<?= Yii::$app->homeUrl; ?>"><span class="fa fa-home"></span></a>
        </li>
        <li class="fb">
            <a href="https://m.facebook.com/NIOSHQ" target="_blank"><span class="fa fa-facebook"></span></a>
        </li>
         <li class="twi">
            <a href="https://twitter.com/niostwit?s=09" target="_blank"><span class="fa fa-twitter"></span></a>
        </li>
         <li class="y-tube">
            <a href="https://www.youtube.com/channel/UCXBn5q8Zv4Bz-LZXWWD7Jxw" target="_blank"><span class="fa fa-youtube"></span></a>
        </li> 
    </ul>
</div>
<!-- Social Wrapper End -->
<!-- Begin Footer section -->
<div class="footer">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="footer__top">
                    <span>Headquarter :</span>
                    National Institute of Open Schooling, A-24/25, Institutional Area, Sector - 62, NOIDA, District Gautam Budh Nagar, Uttar Pradesh - 201 309
                </div>
            </div>
        </div>
    </div>
    <div class="footer__bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="footer__bottom__main">
                        <div class="footer__bottom__main--ls">&copy; 2018 The National Institute of Open Schooling. All Rights Reserved.</div>
                        <div class="footer__bottom__main--rs">
<!--                            <a href="javascript:;">Toll Free : 1800-180-9393</a>-->
                            <a href="mailto:sap.nios@gmail.com">sap.nios@gmail.com</a>  
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Footer section -->

