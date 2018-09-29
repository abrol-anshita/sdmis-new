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
        return $this->outputResponse($this->statusCode, [], ['name' => 'XXX']);
    }
    
    public function actionLogin()
    {
        $postData = Yii::$app->request->post();
        print"<pre>";var_dump($postData);
    }
}
