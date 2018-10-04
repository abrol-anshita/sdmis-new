<?php

namespace api\controllers\service\v1;

use Yii;

/**
 * Description of UserController
 *
 * @author Pawan Kumar
 */
class UserController extends \api\controllers\service\base\BaseApiController
{
    //put your code here
    public function actionIndex()
    {
        print_r($this->model['PublicExamCenterFacultyModel']);die;
        return $this->outputResponse($this->statusCode, [], ['name' => 'XXX']);
    }
   
}
