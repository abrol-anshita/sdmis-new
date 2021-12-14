<?php

namespace frontend\controllers;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\caching\ModelCache;
use yii\web\UploadedFile;

/**
 * Description of TmaController
 *
 * @author Hp
 */
class TmaController extends AppController
{

    private $studentId = 0;
    private $_studentModel = NULL;
    use \frontend\controllers\traits\MigrateStudentTrait;
    
    /**
     * {@inheritdoc}
     */
    

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        }
        return $parentAction;
    }

    public function actionIndex()
    {
        //$studentSubject = \common\models\StudentSubject::getStudentSubject($this->_studentModel->id);
        //print_r($studentSubject);die;
        $params = [
            
            'joinStudentSubject' => true,
            'studentId' => $this->_studentModel->id,
            'academicYearCode' => \common\models\AcademicYear::getAcademicYears([
                'isActive' => 1
            ]),
            'isVerified' => \common\models\Tma::IS_VERIFIED_YES,
            'courseCode' => $this->_studentModel->course_code,
            //'studentSubject' => $studentSubject
        ];

        $model = \common\models\Tma::getAllTmaPapers($params);
        //echo '<pre>';print_r($model);die;
        if(empty($model)) {
           $this->setErrorMessage("Sorry, You canot download Tma as there is no Assignments Available");
           return $this->redirect(\yii\helpers\Url::toRoute(['/home/dashboard']));
        }

        $result = [];
        foreach($model as $tma){
            $subjectCode = $tma->subjectCode->code;
            $result[$subjectCode][] = $tma;
            
        }

        return $this->render('index', [
            'tma' => $result,
            'model' => $model
                    
        ]);
    }

    
	
	public function actionViewAndUploadTma($subjectCode)
    {
        
        $model = new \frontend\models\UploadTmaForm;

        // $requestHeaders = Yii::$app->request->headers->toArray();
        // $user_ip = \components\Helper::GetUserIp();

        $model->status = \common\models\StudentSubjectTmaLog::TMA_UPLOAD;
        // /$model->roleId = Yii::$app->user->identity->role_id;
        $model->subject_code = $subjectCode;
        $model->studentId = $this->_studentModel->id;
        // $model->useragent = $requestHeaders['user-agent'][0];
        // $model->ipaddress = $user_ip;
        //$model->created_by = Yii::$app->user->id;
        
        $tmaPapers = \common\models\Tma::findBySubjectCode($subjectCode, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
            'resultCount' => 'all'
        ]);
        // echo '<pre>';
        // print_r($tmaPapers);die;

        if (Yii::$app->request->isPost && !empty($subjectCode) &&  $model->load(Yii::$app->request->post()) ) {
            $model->subject_code = $subjectCode;
            $model->tma_papers = UploadedFile::getInstance($model, 'tma_papers');
            $model->studentId = $this->_studentModel->id;
            
            if ($model->validate() && $model->save()) {               
                $this->setSuccessMessage("Tma uploaded successfully.");
            } else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));    
            }
        } 
    
        return $this->render('view-and-upload-tma',[
            'tmaPapers' => $tmaPapers,
            'model' => $model
        ]);
        
    }
    
    // private function logTmaActivity($studentId, $status)
    // {
    //     try {
    //         // $requestHeaders = Yii::$app->request->headers->toArray();
    //         // $user_ip = \components\Helper::GetUserIp();

    //         $loggingParams = [
    //             'student_id' => $studentId,
    //             'status' => $status,
    //             'role_id' =>  Yii::$app->user->identity->role_id,
    //             //'ip_address' => $user_ip,
    //             //'datetime' => date('Y-m-d H:i:s'),
    //             //'useragent' => $requestHeaders['user-agent'][0],
                
    //         ];

    //         (new \common\models\StudentSubjectTmaLog)->saveLog($loggingParams);
    //     }
    //     catch (\Exception $ex) {
    //         return FALSE;
    //     }
    //     return TRUE;
    // }
    
}
