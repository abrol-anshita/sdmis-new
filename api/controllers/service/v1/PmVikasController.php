<?php

namespace api\controllers\service\v1;

use Yii;

class PmVikasController extends \api\controllers\service\base\BaseApiController
{
    protected $authentication = FALSE;
    protected $studentAuthentication = TRUE;

    public function actionEnrollCandidates()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid data.']);
        }

        try {
            $postData = json_decode($postParams, true);

            $pmVikas = new \components\PmVikasStudentApi();
            $status = $pmVikas->addStudentsData($postData);
            if($status === true){
                return $this->outputResponse($this->success, [
                    'message' => 'Data Upload Successful.'
                ]);
            }
    
            return $this->outputResponse($status['status'], [
                'message' => $status['message']
            ]);
            
        } catch (\Exception $ex) {
            return $this->outputResponse($this->internalServerError, [
                'message' => $ex->getMessage()
            ]); 
        }
    }
}
