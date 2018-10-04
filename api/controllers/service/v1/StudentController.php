<?php

namespace api\controllers\service\v1;

use Yii;

/**
 * Description of StudentController
 *
 * @author Nitish Mallick
 */
class StudentController extends \api\controllers\service\base\BaseApiController
{
    //put your code here
    public function actionSyncAttendance()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams)) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['error' => 'Please post student data']]);
        }
        print_r($this->model['PublicExamCenterFacultyModel']);die;
        return $this->outputResponse($this->statusCode, [], ['name' => 'XXX']);
    }
   
}
