<?php

namespace result\controllers;

use Yii;

/**
 * Description of AdminController
 *
 * @author Pawan kumar
 */
class AdminController extends \yii\web\Controller
{

    protected $adminLayout = FALSE;

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'user' => 'user',
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function setSuccessMessage($message)
    {
        Yii::$app->session->setFlash('success', $message);
    }

    public function setErrorMessage($message)
    {
        Yii::$app->session->setFlash('error', $message);
    }

    public function render($view, $params = [])
    {
        if ($this->adminLayout) {
            $path = '@result/views/default';
            $controllerView = \Yii::$app->controller->id . "/" . $view;

            $view = $path . '/' . $controllerView;
            $this->layout = '@result/views/default/layouts/main';
        }

        return parent::render($view, $params);
    }

    public function renderPartial($view, $params = [])
    {
        if ($this->adminLayout) {
            $path = '@result/views/default';
            $controllerView = \Yii::$app->controller->id . "/" . $view;

            $view = $path . '/' . $controllerView;
            $this->layout = '@result/views/default/layouts/main';
        }

        return parent::renderPartial($view, $params);
    }

}
