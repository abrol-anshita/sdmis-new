<?php

use yii\helpers\Url;

?>


<?= $this->render('partials/_navigation.php') ; ?>



<div class="ooscbanner">
    <div class="ooscbanner__imgsection">
            <img class="u-img" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/journal-banner.jpg"/>
    </div>
    <div class="ooscbanner__imgsection">
            <img class="u-img" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/journal-banner2.jpg"/>
    </div>
</div>


<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="ooschead">
            The International Journal of Open Schooling
            </div>

            <div class="row">
                <div class="col-md-7">
                    <div class="oosctext">
                        <div class="oosctext__section">
                            <h2 class="head">About the Journal</h2>
                            <p class="text"><strong>The International Journal of Open Schooling is</strong> an international, peer reviewed journal. It aspires to publish high-quality original research papers, articles, review articles, and case studies, in the various fields of <strong>Distance Learning, Open Education, E-learning, Integrated education and Hybrid learning,</strong> which have not been published or considered for publication elsewhere.</p>
                            <p class="text">The journal is published by National Institute of Open Schooling (NIOS), one of the national boards in India under the Ministry...<a class="text-link" href="<?= Url::toRoute(['/modules/ijos/about-journal']) ?>">Read More</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="joural-img"><img  src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/journal-img1.png"/></div>
                </div>
            </div>

           
                    
               
        </div>
    </div>
</div>

<div class="implementation">
    <div class="implementation__content">
        <div class="container">
            <div class="row">
                <div class="col-12">
                   <h2 class="head">AIMS & SCOPE</h2>
                   <p class="text">The aim of the journal is to:</p>
                   <div class="row mt-4">
                     <div class="col-md-6">
                        <ul class="dotslist whitetext">
                            <li class="dotslist__item">Encourage research and publication in the field of open learning and distance education in general and NIOS in particular;</li>
                            <li class="dotslist__item">Provide forum for collaboration and discussion of issues in open and distance learning and e-learning;</li>
                            <li class="dotslist__item">Promote knowledge sharing culture to replicate proven practices amongst ODL institutions; and</li>
                           
                        </ul>
                     </div>
                     <div class="col-md-6">
                        <ul class="dotslist whitetext">
                            <li class="dotslist__item">Demonstrate creative and innovative research which highlights challenges, lessons and achievements in distance/e-learning all over the world.</li>
                            <li class="dotslist__item">The Journal shall be available for dissemination to all academic institutions worldwide and all those who are interested in the subject of open and distance learning and e-learning with a special focus on open and distance learning.</li>
                        </ul>
                     </div>
                   </div>
                </div>
            </div>
        </div>
    </div>
    <div class="implementation__overlay v2"></div>
</div>


<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            
                <div class="obecontent">
                <div class="obecontent__linksection">
                    <h2 class="head">Important Section</h2>
                    <ul class="itemlist">
                        <li class="item">
                            <a class="link" href="<?= Url::toRoute(['/modules/ijos/policy']) ?>">  
                                <div class="imgwrap">
                                    <img class="u-img" src="http://frontend.sdmis.com/static/dist/images/obe/prospectus-icon.png">
                                </div>
                                </a><p class="text"><a class="link" href="javascript:;"></a><a href=" https://nios.ac.in/student-information-section/prospectus.aspx" target="_blank">Review Policy</a></p>
                            
                        </li>

                        <li class="item">
                            <a class="link" href="<?= Url::toRoute(['/modules/ijos/policy']) ?>">  
                                <div class="imgwrap">
                                    <img class="u-img" src="http://frontend.sdmis.com/static/dist/images/obe/img10.png">
                                </div>
                                </a><p class="text"><a class="link" href="javascript:;"></a><a href=" https://nios.ac.in/student-information-section/prospectus.aspx" target="_blank">Plagiarism Policy</a></p>
                            
                        </li>
                      
                       
                        <li class="item">
                            <a class="link" href="<?= Url::toRoute(['/modules/ijos/guidelines-authors']) ?>">  
                                <div class="imgwrap">
                                    <img class="u-img" src="http://frontend.sdmis.com/static/dist/images/obe/img5.png">
                                </div>
                                </a><p class="text"><a class="link" href="javascript:;"></a><a href="https://nios.ac.in//departmentsunits/academic/open-basic-education-(obe).aspx" target="_blank">Guidelines for Authors</a></p>
                            
                        </li>
                        <li class="item">
                            <a class="link" href="<?= Url::toRoute(['/modules/ijos/publishing-ethics']) ?>">  
                                <div class="imgwrap">
                                    <img class="u-img" src="http://frontend.sdmis.com/static/dist/images/obe/img9.png">
                                </div>
                                </a><p class="text"><a class="link" href="javascript:;"></a><a href="https://nios.ac.in//departmentsunits/academic/open-basic-education-(obe).aspx" target="_blank">Publishing Ethics </a> </p>
                            
                        </li>
                        
                    </ul>
                </div>
                </div>
            
        </div>
    </div>
</div>


