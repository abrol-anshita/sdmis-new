<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\ExaminationPaper;
use common\models\caching\ModelCache;

/**
 * Description of ExaminerController
 *
 * @author Pawan Kumar
 */
class ExaminerController extends AdminController
{

    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => ['verify-paper']
            ]
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }

    public function actionIndex()
    {
        $date = date('Y-m-d');
        $subjects = [];
        $examOnDemandModel = \common\models\ExamOnDemand::groupByMonthlyExamCalendar($date);
        if ($examOnDemandModel !== NULL) {
            foreach ($examOnDemandModel as $exam) {
                $subjects[$exam['confirm_date']][] = $exam['name'];
            }
        }

        return $this->render('index', ['subjects' => $subjects, 'date' => $date]);
    }

    public function actionSummary()
    {
        $searchModel = new \common\models\search\ExaminationPaperSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionVerifyPaper($guid)
    {
        try {
            $model = \common\models\ExaminationPaper::findByGuid($guid, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }

            $status = ($model->is_verified == ExaminationPaper::IS_VERIFIED_YES) ? ExaminationPaper::IS_VERIFIED_NO : ExaminationPaper::IS_VERIFIED_YES;
            $model->is_verified = $status;
            $model->save(TRUE, ['is_verified']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionDelete($guid)
    {
        try {
            $model = \common\models\ExaminationPaper::findByGuid($guid, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }

            $model->delete();
            $this->setSuccessMessage('Examination Paper deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['examiner/summary']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionUploadSecondaryExam()
    {

        $model = new \frontend\modules\admin\models\UploadForm;
        if (Yii::$app->request->isPost) {
            $model->course_code = 1;
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('Secondary Examination Paper uploaded successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['examiner/summary']));
            }
        }
        
        $subjects = \common\models\Subject::getSubjectDropdown(1);
        return $this->render('secondary-upload', [
                    'secondary' => TRUE,
                    'model' => $model,
                    'subjects' => $subjects
        ]);
    }

    public function actionUploadSeniorSecondaryExam()
    {
        $model = new \frontend\modules\admin\models\UploadForm;
        if (Yii::$app->request->isPost) {
            $model->course_code = 2;
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('Senior Secondary Examination Paper uploaded successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['examiner/summary']));
            }
        }

        $subjects = \common\models\Subject::getSubjectDropdown(2);
        return $this->render('senior-secondary-upload', [
                    'seniorSecondary' => TRUE,
                    'model' => $model,
                    'subjects' => $subjects
        ]);
    }
    
    public function actionDownload($guid)
    {
        $model = ExaminationPaper::findByGuid($guid);
        if ($model == NULL) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $response = Yii::$app->getResponse();
        $response->setDownloadHeaders($model['filename'], 'application/pdf', false);
        $response->content = base64_decode($model['filecontent']);
    }
}
