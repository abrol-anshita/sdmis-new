<?php

namespace api\controllers\service\v1;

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
}
