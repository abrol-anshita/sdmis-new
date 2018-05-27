<?php

namespace frontend\controllers;

/**
 * Description of RegistrationController
 *
 * @author Pawan Kumar
 */
class RegistrationController extends AppController
{
    public function actionIndex()
    {
        $states = \common\models\location\State::getStateDropdown();
        
        $courses = \common\models\Course::getCoursesList();

        $model = new \frontend\models\RegistrationForm;

        return $this->render('index', ['model' => $model, 'states' => $states]);
    }

}
