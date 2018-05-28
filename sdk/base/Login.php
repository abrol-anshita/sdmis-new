<?php

/**
 *
 * @author Pawan Kumar
 */
Class Login
{
    public function authentation()
    {
        $model = new \frontend\modules\admin\models\LoginForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->login()) {
                return components\Helper::outputJsonResponse(['success' => 1]);
            }
            else {
                return components\Helper::outputJsonResponse(['success' => 0, 'errors' => $model->errors]);
            }
        }

        return components\Helper::outputJsonResponse(['success' => 0, 'errors' => ['Oops! invalid authentication.']]);
    }

    public function forgetPassword()
    {
        
    }

}
