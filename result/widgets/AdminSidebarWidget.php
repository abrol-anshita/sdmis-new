<?php

namespace result\widgets;

use Yii;
use yii\base\Widget;
use yii\helpers\Url;

/**
 * Description of AdminSidebarWidget
 *
 * @author Pawan Kumar
 */
class AdminSidebarWidget extends Widget
{
    private $menu = [];

    public function init()
    {
       
        parent::init();
        $this->adminMenu();
        
    }
    
    public function adminMenu()
    {
        $this->menu = [
            'home' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/home/index']),
                'name' => 'Dashboard'
            ],
            'upload-result' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/home/public-exam-result']),
                'name' => 'Upload Result'
            ],
            'result' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['result/index']),
                'name' => 'Result Processing'
            ],
            'analytics' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['analytics/index']),
                'name' => 'Queued Analytics'
            ],
        ];
    }

    

    public function run()
    {
        return $this->render('sidebar', [
                    'menu' => $this->menu
        ]);
    }

}
