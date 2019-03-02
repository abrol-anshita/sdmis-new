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
                'icon' => 'fa fa-cloud',
                'url' => Url::toRoute(['/home/public-exam-result']),
                'name' => 'Upload Result'
            ],
            'result' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['result/index']),
                'name' => 'Result Manager'
            ],
            'process' => [
                'icon' => 'fa fa-refresh',
                'url' => Url::toRoute(['process/index']),
                'name' => 'Result Processing'
            ],
            'type' => [
                'icon' => 'fa fa-cog',
                'url' => Url::toRoute(['configuration/index']),
                'name' => 'Configurations'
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
