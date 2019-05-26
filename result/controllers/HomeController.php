<?php

namespace result\controllers;

use Yii;
use result\models\ResultStats;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends \yii\web\Controller
{

    protected $adminLayout = FALSE;

     public function actionIndex()
    {
        $model = new \app\models\SearchModel;
        return $this->render('index', [
                    'model' => $model
        ]);
    }

    public function actionOnDemand($type)
    {
        $model = new \app\models\SearchModel;
        return $this->render('_on-demand', [
                    'model' => $model,
                    'type' => $type
        ]);
    }
	
	public function actionValidate()
	{
		 $model = new \app\models\SearchModel;
		$request = \Yii::$app->getRequest();
		if ($request->isPost && $model->load($request->post())) {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
			return ActiveForm::validate($model);
		}
	}

    public function actionPublicExam()
    {
        $model = new \app\models\SearchModel;
        return $this->render('_public-exam', [
                    'model' => $model
        ]);
    }

    public function actionSearch()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \yii\web\HttpException(400, 'Invalid Request.');
        }

        $postParams = Yii::$app->request->post();
		print "<pre>";
		print_r($postParams);die;
		if(!empty($postParams['robottoken'])) {
			throw new \yii\web\HttpException(400, 'Invalid Request.');
		}
		
		
        if (!isset($postParams['SearchModel']['roll_number']) || empty($postParams['SearchModel']['roll_number'])) {
            throw new \yii\web\HttpException(500, 'Roll number can not be blank.');
        }
        $type = $postParams['SearchModel']['type'];
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $penaltyType = [];
        if ($type == \app\models\SearchModel::TYPE_ONDEMAND) {
            $resultModel = \app\models\SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $postParams['SearchModel']['roll_number']])->one();
        }

        if ($type == \app\models\SearchModel::TYPE_PUBLIC_EXAM || $type == \app\models\SearchModel::TYPE_RW_LETTER) {
            $resultModel = \app\models\PublicExamResult::find()->where('OLROLL=:rollNo', [':rollNo' => $postParams['SearchModel']['roll_number']])->one();
            if (!empty($resultModel)) {
                $penaltyType = \app\models\PenaltyType::find()->where('code=:code', [':code' => $resultModel['PTAG']])->one();
            }
        }
        if ($resultModel !== NULL) {
            if ($type == \app\models\SearchModel::TYPE_RW_LETTER) {
                $unfairMeansModel = \app\models\UnfairMeans::find()->where('rollno_n=:rollNo', [':rollNo' => $postParams['SearchModel']['roll_number']])->one();
                if (empty($unfairMeansModel)) {
                    return [
                        'status' => 0,
                        'data' => 'Sorry, No unfair means record found with Roll Number: ' . $postParams['SearchModel']['roll_number'],
                    ];
                }
                return [
                    'status' => 1,
                    'data' => $this->renderAjax('_rw-letter', ['result' => $resultModel, 'type' => $postParams['SearchModel']['type'], 'unfairMeansModel' => $unfairMeansModel]),
                ];
            }
            return [
                'status' => 1,
                'data' => $this->renderAjax('result_new', [
                    'result' => $resultModel,
                    'type' => $postParams['SearchModel']['type'],
                    'penaltyType' => $penaltyType
                ]),
            ];
        }
        return [
            'status' => 0,
            'data' => 'Sorry, No result found with Roll Number: ' . $postParams['SearchModel']['roll_number'],
        ];
    }

    public function actionPrint($rollnumber)
    {
        $secondaryResultModel = \app\models\SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $rollnumber])->one();
        if ($secondaryResultModel !== NULL) {
            return $this->renderPartial('result-pdf', ['result' => $secondaryResultModel]);
        }

        return $this->redirect(['index']);
    }

    public function actionResultPdf()
    {
        if (!Yii::$app->request->isPost) {
            throw new \yii\web\HttpException(400, 'Invalid Request.');
        }
        $rollNumber = Yii::$app->request->post('rollNumber');
        if (empty($rollNumber)) {
            return $this->redirect(['index']);
        }
        $result = \app\models\SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $rollNumber])->one();

        if (empty($result)) {
            return $this->redirect(['index']);
        }

        $html2pdf = new Html2Pdf('P', 'A4');
        $html2pdf->pdf->SetDisplayMode('fullpage');
        $html2pdf->setTestTdInOnePage(false);
        $html = $this->renderAjax('result-pdf', ['result' => $result, 'enablePrint' => 0]);
        $html2pdf->writeHTML($html);
        $html2pdf->output($rollNumber . '.pdf', 'I');
        exit;
    }

    public function actionGetResult($enrollmentNo, $publicExam = false, $ondemand = false)
    {
        if ($publicExam) {
            $resultModel = \app\models\PublicExamResult::find()->where('OLROLL=:rollNo', [':rollNo' => $enrollmentNo])->asArray()->one();
        }
        else if ($ondemand) {
            $resultModel = \app\models\SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $enrollmentNo])->asArray()->one();
        }
        else {
            $resultModel = \app\models\PublicExamResult::find()->where('OLROLL=:rollNo', [':rollNo' => $enrollmentNo])->asArray()->one();
            if (empty($resultModel)) {
                $resultModel = \app\models\SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $enrollmentNo])->asArray()->one();
            }
        }
        if (empty($resultModel)) {
            return \yii\helpers\Json::encode([
                        'status' => 0,
                        'data' => []
            ]);
        }
        return \yii\helpers\Json::encode([
                    'status' => 1,
                    'data' => $resultModel
        ]);
    }

    public function actionRwLetter()
    {
        die('RW letter has been closed !!');
        $model = new \app\models\SearchModel;
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $model->load($postData);
            print_r($model);
            die;
        }
        return $this->render('_rw-letter-form', [
                    'model' => $model
        ]);
    }
}
