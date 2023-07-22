<?php
$pageTitle = 'NIOS - IJOS Portal';
include("includes/core/_global-header.php");
?>
<?php
    include("includes/layout/_header.php");
?>

<?php
    include("includes/layout/_navigation.php");
?>


<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="ooschead">
            Contact Us
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="contact-text">
                        <h3 class="contact-text__head">PUBLISHER</h3>
                        <div class="contact-text__text">
                            <strong>National Institute of Open Schooling</strong><br/>
                            A-24-25, Institutional Area,<br/>
                            Sector-62, NOIDA-201309,<br/>
                            Uttar Pradesh<br/><br/>
                            Website: www.nios.ac.in 

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="contact-text">
                        <h3 class="contact-text__head">CHIEF-EDITOR</h3>
                        <div class="contact-text__text">
                            <strong>Dr. Rajiv Kumar Singh</strong><br/>
                            Director(Academic)<br/>
                            National Institute of Open Schooling<br/>
                            A-24-25, Institutional Area,<br/>
                            Sector-62, NOIDA-201309,<br/>
                            Uttar Pradesh<br/>
                            Email: <?= \components\Helper::emailMasking('ijos@nios.ac.in')?> <br/>
                            Contact no-01204626903
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    include("includes/layout/_footer.php");
    include("includes/core/_script.php");
?>

