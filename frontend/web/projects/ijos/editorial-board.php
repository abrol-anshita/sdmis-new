<?php
use yii\helpers\Html;
$pageTitle = 'NIOS - IJOS Portal';
include("includes/core/_global-header.php");
?>
<?php
    include("includes/layout/_header.php");
?>
<style>
  .c-martyrs__listitem-item .imgwrap{
    width: 100px;
    margin-bottom: 0px;
    display: flex;
    align-items: center;
    background: #17b3be;
  }

  .c-martyrs__listitem-item .imgwrap.orange{
    background: #ff7f4f;
  }
  .c-martyrs__listitem-item .imgwrap .u-img {
    width: 100%;
    height: auto;
    object-fit: cover;
  }
</style>
<?php
    include("includes/layout/_navigation.php");
?>

<div class="container mt-4">
  <div class="row">
    <div class="col-12">
      <div class="ooschead"> EDITORIAL BOARD</div>
      <div class="c-martyrs c-martyrs-xs">
        <div class="c-martyrs__listitem">
            <div class="c-martyrs__listitem">
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Rajiv Kumar Singh</h3>
                        <h3 class="subhead">Chief Editor &nbsp;&nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            Director(Academic)
                        </h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">Email:diracad@nios.ac.in  </p>
                        <p class="detail"><img class="u-img" src="../dist/images/icons/check-orange.svg" class="u-img"/><a href="https://www.nios.ac.in/about-us/staff-list/director-academic.aspx" target="_blank"> https://www.nios.ac.in/about-us/staff-list/director-academic.aspx </a></p>
                    </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Prof. Sadia Afroze Sultana</h3>
                        <h3 class="subhead">Professor</h3>
                        <p class="detail">Bangladesh Open University,Board Bazar, Gazipur-1705, Bangladesh </p>
                        <p class="detail">Email:sadia.os@bou.ac.bd </p>
                        <p class="detail"><img class="u-img" src="../dist/images/icons/check-orange.svg" class="u-img"/><a href="https://www.bou.ac.bd/public/OSFacultyMember/197411010557" target="_blank">https://www.bou.ac.bd/public/<br>OSFacultyMember/197411010557</a></p>
                    </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Tony Mays</h3>
                        <h3 class="subhead">Education Specialist : Open Schooling</h3>
                        <p class="detail">Commonwealth of Learning, Canada
                        </p>
                        <p class="detail">Email:tmays@col.org</p>
                        <p class="detail"><img class="u-img" src="../dist/images/icons/check-orange.svg" class="u-img"/><a href="https://www.col.org/" target="_blank"> https://www.col.org/ </a></p>
                    </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Ramesh C. Sharma</h3>
                        <h3 class="subhead">Associate Professor</h3>
                        <p class="detail">School of Global Affairs, 
                                        Ambedkar University,
                                        Lothian Road, Kashmere Gate,
                                        Delhi - 110006, India
                        </p>
                        <p class="detail">Email:rcsharma@aud.ac.in </p>
                        <p class="detail"><img class="u-img" src="../dist/images/icons/check-orange.svg" class="u-img"/><a href="https://aud.delhi.gov.in/ramesh-chander-sharma" target="_blank"> https://aud.delhi.gov.in/ramesh-chander-sharma </a></p>
                    </div>
                </div>
                
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Tommie Hamaluba </h3>
                        <h3 class="subhead">Subject Specialist, Programme Developer</h3>
                        <p class="detail">College of Open Schooling, Botswana Open University,
                            Block 6, 37807 D'Kar, Gaborone, Botswana
                        </p>
                        <p class="detail">Email:thamaluba@staff.bou.ac.bw  </p>
                        </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Tarun </h3>
                        <h3 class="subhead">Deputy Director(Academic)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">Email:tarun@nios.ac.in </p>
                        </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Bal Krishan Rai</h3>
                        <h3 class="subhead">Deputy Director(Academic)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">Email:bkrai@nios.ac.in </p>
                        <p class="detail"><img class="u-img" src="../dist/images/icons/check-orange.svg" class="u-img"/><a href="https://www.nios.ac.in/about-us/staff-list/brief-profile-academic/bkrai.aspx" target="_blank"> https://www.nios.ac.in/about-us/staff-list/brief-profile-academic/bkrai.aspx </a> </p>
                    </div>
                </div> 
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Azmat Noori</h3>
                        <h3 class="subhead">Assistant Director (Academic)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">azmatnoori@nios.ac.in </p>
                    </div>
                </div> 
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Sanghmitra Suryapani</h3>
                        <h3 class="subhead">Assistant Director (Academic)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">drsanghmitra@nios.ac.in </p>
                    </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Ms. Anshul Kharbanda</h3>
                        <h3 class="subhead">Assistant Director (Academic)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">anshul@nios.ac.in </p>
                    </div>
                </div>
          <div class="c-martyrs__listitem-item">
            <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
            <div class="content">
              <h3 class="head">Ms. Manju Churungu </h3>
              <h3 class="subhead">Assistant Librarian </h3>
              <p class="detail">Library Unit, NIOS,A-24-25, Sector 62, NOIDA, Uttar Pradesh-201309 </p>
              <p class="detail">Contact No-0120-4089890, Email:manjuchrungu@nios.ac.in'</p>
            </div>
          </div>
          
                
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Ms. Umang Chauhan </h3>
                        <h3 class="subhead">Academic Officer (Home Science)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">Email:aohomesc@nios.ac.in</p>
                        </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Dr. Alka Singh</h3>
                        <h3 class="subhead">Research and Evaluation Officer</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">Email:reo@nios.ac.in </p>
                        </div>
                </div>
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Ms. Atreyee Sinha</h3>
                        <h3 class="subhead">Academic Officer (English)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">Email:aoeng@nios.ac.in </p>
                        </div>
                </div>  
                <div class="c-martyrs__listitem-item">
                    <div class="imgwrap orange"> <img class="u-img" src="../dist/images/board-image2.png" class="u-img"/> </div>
                    <div class="content">
                        <h3 class="head">Sh.Shravan kumar Pendyala</h3>
                        <h3 class="subhead">Academic Officer (Fine Art)</h3>
                        <p class="detail">National Institute of Open Schooling,A 24/25, Sector-62, NOIDA 201309 (UP), India 
                        </p>
                        <p class="detail">Email:aofineart@nios.ac.in </p>
                        </div>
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