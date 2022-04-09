
<div class="container">
<div class="adm-c-header__wrapper adm-c-header__wrapper-xs design2">
    <div class="adm-c-header__wrapper__ls">
        <a href="javascript:;" class="adm-c-header__wrapper__responsiveLogo">
            <img src="static/images/logos/theme-logo.png" class="img-fluid" alt="logo">
        </a>
        <div class="adm-c-header__wrapper__brandingName">NATIONAL INSTITUTE OF OPEN SCHOOLING</div>
    </div>
    <div class="adm-c-header__wrapper__rs">
        <a href="javascript:;" class="adm-c-header__wrapper__hamburgerIcon">
            <span class="fa fa-bars icon"></span>
        </a>
       
        <div class="adm-c-header__wrapper__notify dropdown">
        

        </div>
        <div class="adm-c-header__wrapper__userInfo dropdown">
            <a href="javascript:;" class="dropdown-toggle user-image u-radius50 image-covered" data-toggle="dropdown" style="background-image: url('static/dist/images/person.jpg')">
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="user-info">
                    <div class="user-info__image u-radius50 image-covered" style="background-image: url('static/dist/images/person.jpg')"></div>
                    <div class="user-info__content">
                        <div class="user-info__content__label">Mayank Mehendiratta</div>
                        <div class="user-info__content__description">UI Developer</div>

                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">View Profile</a>
                <a href="<?= yii\helpers\Url::toRoute(['auth/logout']) ?>" class="dropdown-item logout logoutBtn"> Logout </a>
              
            </div>
        </div>
    </div>
</div>
</div> 
  
<div class="adm-c-pageHeader design1 cmt-15">
      <div class="adm-c-pageHeader__item">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
                      <li class="breadcrumb-item "><a href="/admin/home/index">Dashboard</a></li>
                  </ol>
      </nav>
    </div>
    </div>


<?= $this->render('_study-center-info.php') ?>