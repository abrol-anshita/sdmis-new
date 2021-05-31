<?php

namespace api\controllers\service\v1;

use Yii;
use api\controllers\service\base\BaseApiController;
use common\models\Student;

class StudentInfoController extends BaseApiController
{
    protected $authentication = FALSE;
    protected $studentAuthentication = TRUE;

    public function actionGetStudentData()
    {
        $postParams = Yii::$app->request->post('student');
        if (empty($postParams) || empty($postParams['referenceNo'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Reference number cannot be Blank.']);
        }

        $referenceNo = $postParams['referenceNo'];
        $model = new Student;
        if($model->getStudentAndSubjectData($referenceNo)){
            return $this->outputResponse($this->statusCode, $model->errors, $model->data);
        }

        return $this->outputResponse($this->internalServerError, !empty($model->errors) ? $model->errors : [
                    'message' => 'Sorry, Invalid reference number '
        ]);



        


    }
}