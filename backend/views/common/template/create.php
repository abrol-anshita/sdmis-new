 <?php
$title = (isset($model->id) && $model->id > 0) ? 'Edit Template' : 'Create Template';
$this->title = $title;

$this->registerJs('TemplateController.editor();');
?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
         <?= $this->render('/layouts/partials/flash-message.php') ?>
      </div>
      
             <div class="adm-basicBlock white">
                    <?= $this->render('partials/_form.php', ['model' => $model, 'source' => (isset($source)) ?  $source : '']) ?>
             </div>
          
    </div>
</div>
