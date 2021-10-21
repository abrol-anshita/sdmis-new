<?php

namespace api\controllers\service\v1;

use common\models\PcpBatch;
use common\models\PcpCalendar;
use common\models\StudyCenter;
use Yii;

/**
 * Description of StudyCentreController
 *
 * @author Nitish
 */
class StudyCentreController extends \api\controllers\service\base\BaseApiController
{

    protected $authentication = false;

    public function actionCheckPcpSchedule()
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.']);
        }

        if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.']);
        }

        if (empty($postParams['code'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty study centre code']);
        }

        $studyCentreModel = StudyCenter::findByCode($postParams['code']);

        if (empty($studyCentreModel)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid study centre code.']);
        }

        $date = !empty($postParams['date']) ? date('Y-m-d', strtotime($postParams['date'])) : date('Y-m-d');
        $queryparams = [
            'studyCenterId' => $studyCentreModel['id'],
            'joinPcpBatch' => 'innerJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ];

        if (!empty($postParams['subjectCode'])) {
            $queryparams['subjectCode'] = $postParams['subjectCode'];
        }

        $PcpCalendar = PcpCalendar::findByDate($date, $queryparams);

        if (empty($PcpCalendar)) {
            return $this->outputResponse($this->badRequest, ['message' => 'No PCP Schedule found for date: ' . date('d-m-Y', strtotime($date))]);
        }

        $batchData = PcpBatch::buildPcpBatchData($PcpCalendar);

        return $this->outputResponse($this->statusCode, [], $batchData);
    }

    public function actionUpdate()
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.']);
        }

        if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.']);
        }

        if (empty($postParams['code'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty study centre code']);
        }

        if (empty($postParams['eserviceType'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty study centre e-service type']);
        }

        if (empty($postParams['data'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty study centre update data']);
        }

        $studyCentreModel = StudyCenter::findByCode($postParams['code']);

        if (empty($studyCentreModel)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid study centre code.']);
        }

        $result = StudyCenter::_updateDetails($postParams['code'], [
            'eserviceType' => $postParams['eserviceType'],
            'data' => $postParams['data'],
        ]);

        return $this->outputResponse($this->statusCode, [], $result);
    }

    public function actionCreate()
    {
        try {
            $postParams = Yii::$app->request->post();
            // print_r($postParams);die;

            if (empty($postParams)) {
                return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.']);
            }

            if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'])) {
                return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.']);
            }

            if (empty($postParams['code'])) {
                return $this->outputResponse($this->badRequest, ['message' => 'empty study centre code']);
            }

            if (empty($postParams['data'])) {
                return $this->outputResponse($this->badRequest, ['message' => 'empty study centre update data']);
            }

            $studyCentreModel = StudyCenter::findByCode($postParams['code']);

            if (!empty($studyCentreModel)) {
                return $this->outputResponse($this->badRequest, ['message' => 'Study centre exist with this code.']);

            }
            $model = new StudyCenter;
            $model->code = $postParams['code'];
            $model->created_by = 1;
            $model->modified_by = 1;
            $postData = ['StudyCenter' => $postParams['data']] ?? [];

            if ($model->load($postData) && $model->validate()) {
                $model->command_id = empty($model->command_id) ? 0 : $model->command_id;
                $model->is_disabled = empty($model->is_disabled) ? 0 : $model->is_disabled;
                $model->study_center_type = empty($model->study_center_type) ? 0 : $model->study_center_type;
                if ($model->save()) {
                    $this->__saveUser($model);
                    $this->setSuccessMessage('Study center saved successfully.');
                    $result = ['guid' => $model->guid];
                    return $this->outputResponse($this->statusCode, [], $result);
                    // return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));
                }
            }
            return $this->outputResponse($this->badRequest, ['message' => json_encode($model->errors)]);

        } catch (Exception $e) {
            return $this->outputResponse($this->badRequest, ['message' => $e->getMessage()]);
        }

    }

    /**
     * save user
     * @param type $studyCenter
     * @return boolean
     */
    private function __saveUser($studyCenter)
    {
        $userConnectionExist = \common\models\UserConnection::find()
            ->where(['study_center_id' => $studyCenter->id])
            ->asArray()
            ->one();

        if (!empty($userConnectionExist)) {
            return false;
        }

        $prefix = 'AI';
        if ($studyCenter->category == StudyCenter::CATEGORY_OBE) {
            $prefix = 'AA';
        } else if ($studyCenter->category == StudyCenter::CATEGORUY_VOCATIONAL) {
            $prefix = 'AVI';
        }
        $model = new \frontend\modules\admin\models\UserForm;
        $model->username = $prefix . $studyCenter->code;
        $model->firstname = (!empty($studyCenter->name)) ? $studyCenter->name : 'N/A';
        $model->lastname = 'N/A';
        $model->email = $studyCenter->email;
        $model->status = \common\models\caching\ModelCache::IS_ACTIVE_YES;
        $model->password = $prefix . $studyCenter->id . '@2019';
        $model->verifypassword = $model->password;
        $model->role_id = \common\models\Role::ROLE_STUDYCENTER;
        $model->study_center_id = $studyCenter->id;

        if ($model->validate() && $model->save()) {
            Yii::$app->email->sendStudyCenterRegistrationSuccessEmail($model);
            return true;
        }

        return false;
    }

}
