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
                return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.'], null);
            }

            if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'])) {
                return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.'], null);
            }

            if (empty($postParams['data'])) {
                return $this->outputResponse($this->badRequest, ['message' => 'empty study centre update data'], null);
            }

            $transaction = Yii::$app->db->beginTransaction();

            $model = new StudyCenter;
            $model->created_by = 1;
            $model->modified_by = 1;
            $postData = ['StudyCenter' => $postParams['data']] ?? [];
            $result = [];
            if ($model->load($postData) && $model->validate()) {
                $model->command_id = empty($model->command_id) ? 0 : $model->command_id;
                $model->is_disabled = empty($model->is_disabled) ? 0 : $model->is_disabled;
                $model->study_center_type = empty($model->study_center_type) ? 0 : $model->study_center_type;
                if (!$model->save()) {
                    return $this->outputResponse($this->badRequest, ['message' => json_encode($model->errors)], null);
                }
                $model->createStudyCenterUser($model);
                $result = ['guid' => $model->guid];
            } else {
                return $this->outputResponse($this->badRequest, ['message' => json_encode($model->errors)], null);
            }
            $transaction->commit();
            return $this->outputResponse($this->statusCode, null, $result);
        } catch (Exception $e) {
            // $transaction->rollBack();
            return $this->outputResponse($this->badRequest, ['message' => $e->getMessage()], null);
        }
    }

}
