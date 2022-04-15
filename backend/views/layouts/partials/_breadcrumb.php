<div class="adm-c-pageHeader design1 cmt-15">
    <div class="adm-c-pageHeader__item">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
            <li class="breadcrumb-item "><a href="/admin/home/index"><?= $this->title ?></a></li>
      </ol>
      </nav>
</div>
<div class="adm-c-pageHeader__item ml-auto">
      <ul class="adm-c-pageHeader__action">
            <li class="adm-c-pageHeader__action-item">
              <a href="javascript:;" class="adm-c-pageHeader__action-item-link js-searchBreadcrumb">
                  <span class="adm-c-pageHeader__action-item-icon "></span>
                     <span class="adm-c-pageHeader__action-item-value">Search <i class="icon fa fa-angle-down"></i> </span>
              </a>
            </li>
             <li class="adm-c-pageHeader__action-item">
                <a href="/admin/user/create" class="adm-c-pageHeader__action-item-link ">
                    <span class="adm-c-pageHeader__action-item-icon fa fa-plus"></span>
                    <span class="adm-c-pageHeader__action-item-value"> 
                        <a class="" href="<?= yii\helpers\Url::toRoute(['course/save']) ?>">New</a>
                     </span>
                 </a>
             </li>
         </ul>
    </div>
</div>