<?php

namespace result\controllers\modules;

use Yii;
/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends \result\controllers\AdminController
{
    protected $adminLayout = TRUE;


    public function actionIndex()
    {
        return $this->render('index');
        
    }
    
    public function actionUploadResult()
    {
        
    }
    
    
}
