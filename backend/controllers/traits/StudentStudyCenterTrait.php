<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\traits;

use Yii;

/**
 *
 * @author Pawan Kumar
 */
trait StudentStudyCenterTrait
{

    public function actionLoadStudyCenterModal()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $guid = Yii::$app->request->post('guid');
        $model = $this->findByModel($guid);

        $sheetAvailableStudyCenters = \common\models\StudyCenterSeat::findAvailableStudyCenter($model->stream_code, $model->block_code, $model->academic_year_code);

        //Get Student StudyCenter
        $params = [
            'orderBy' => [
                'student_study_center.perference' => SORT_ASC
            ],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        $studentStudyCenters = \common\models\StudentStudyCenter::findByStudentId($model->id, $params);
        $template = $this->renderPartial('/layouts/partials/_study-center-modal', [
            'student' => $model,
            'selectedStudyCenters' => $studentStudyCenters,
            'availableStudyCenters' => $sheetAvailableStudyCenters
        ]);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionSaveStudyCenter()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['guid']) || empty($postParams['studyCenters'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = $this->findByModel($postParams['guid']);

        try {

            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId($model->id, ['resultCount' => \common\models\caching\ModelCache::RETURN_ALL]);
            if (count($studentStudyCenter) >= 3) {
                throw new \components\exceptions\AppException('Oops! You have already allocated 3 AI centers');
            }

            $i = 1;
            foreach ($postParams['studyCenters'] as $center) {

                $studyCenterModel = \common\models\StudyCenter::findById($center, ['status' => \common\models\caching\ModelCache::IS_ACTIVE_YES]);
                if (empty($studyCenterModel)) {
                    continue;
                }

                if ((count($studentStudyCenter) + $i) > 3) {
                    continue;
                }

                $data = [
                    'student_id' => $model->id,
                    'study_center_id' => $studyCenterModel['id'],
                    'perference' => count($studentStudyCenter) + $i
                ];

                (new \common\models\StudentStudyCenter)->saveStudyCenter($data);
                $i++;
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

}
