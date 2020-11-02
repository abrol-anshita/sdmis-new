<?php

namespace result\controllers;

use Yii;
use yii\bootstrap\ActiveForm;
use components\exceptions\AppException;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends \yii\web\Controller
{

    protected $adminLayout = FALSE;

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'common\components\captcha\CaptchaAction',
                'width' => 150,
                'height' => 70,
                'fontFile' => Yii::getAlias('@webroot') . '/static/dist/deploy/times-new-roman.ttf',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }
    
    public function actionValidate()
    {
        $model = new \result\models\SearchModel;
        $request = \Yii::$app->getRequest();
        if ($request->isPost && $model->load($request->post())) {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }
    }

    public function actionIndex()
    {
        return $this->render('index');
    }
    
    public function actionSearchResult()
    {
        $model = new \result\models\SearchModel;
        return $this->render('_search-result', [
                    'model' => $model
        ]);
    }

    public function actionSearch()
    {
        $postParams = Yii::$app->request->post();
        if (!empty($postParams['SearchModel']['robottoken'])) {
            throw new \yii\web\HttpException(400, 'Invalid Request.');
        }


        if (!isset($postParams['SearchModel']['roll_number']) || empty($postParams['SearchModel']['roll_number'])) {
            throw new \yii\web\HttpException(500, 'Roll number can not be blank.');
        }
        
        $resultModel = \result\models\Result::findByEnrollment($postParams['SearchModel']['roll_number']);
        if (empty($resultModel)) {
            throw new AppException('Sorry, No result found with Roll Number: ' . $postParams['SearchModel']['roll_number']);
        }
        $resultSubjects = \result\models\ResultSubject::findByResultId($resultModel['id'], [
                    'selectCols' => [
                        'result_subject.*',
                        'subject.name as subjectName'
                    ],
                    'joinSubject' => 'innerJoin',
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        
        return $this->render('_view-result', [
            'result' => $resultModel,
            'resultSubjects' => $resultSubjects
        ]);
    }

//    public function actionPrint($rollnumber)
//    {
//        $secondaryResultModel = \app\models\SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $rollnumber])->one();
//        if ($secondaryResultModel !== NULL) {
//            return $this->renderPartial('result-pdf', ['result' => $secondaryResultModel]);
//        }
//
//        return $this->redirect(['index']);
//    }
//
//    public function actionResultPdf()
//    {
//        if (!Yii::$app->request->isPost) {
//            throw new \yii\web\HttpException(400, 'Invalid Request.');
//        }
//        $rollNumber = Yii::$app->request->post('rollNumber');
//        if (empty($rollNumber)) {
//            return $this->redirect(['index']);
//        }
//        $result = \app\models\SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $rollNumber])->one();
//
//        if (empty($result)) {
//            return $this->redirect(['index']);
//        }
//
//        $html2pdf = new Html2Pdf('P', 'A4');
//        $html2pdf->pdf->SetDisplayMode('fullpage');
//        $html2pdf->setTestTdInOnePage(false);
//        $html = $this->renderAjax('result-pdf', ['result' => $result, 'enablePrint' => 0]);
//        $html2pdf->writeHTML($html);
//        $html2pdf->output($rollNumber . '.pdf', 'I');
//        exit;
//    }
    
    public function actionQrcode($params)
    {     
        if (empty($params)) {
            return;
        }
        $text = "";
        $getParams = unserialize($params);
        $text = implode('/', $getParams);
        $qrcode = Yii::$app->get('qrcode');
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $qrcode->getContentType());

        return $qrcode
                        ->setText($text)
                        ->setSize(130)
                        ->setMargin(5)
                        ->writeString();
    }
}
