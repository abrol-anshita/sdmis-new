<?php

namespace frontend\controllers;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\caching\ModelCache;
use yii\web\UploadedFile;
use common\models\Block;
use common\models\BlockDate;
use common\models\StudentFee;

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
        $eligible = $this->_checkTmaUploadEligibility();
        if(!$eligible){
           throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }  
        //$studentSubject = \common\models\StudentSubject::getStudentSubject($this->_studentModel->id);
        //print_r($studentSubject);die;
        $params = [
            'inTmaReceived' => [StudentSubject::TMA_NOT_RECEIVE, StudentSubject::TMA_FEE_RECEIVED, null],
            'studentId' => $this->_studentModel->id,
            'academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
            'isVerified' => \common\models\Tma::IS_VERIFIED_YES,
            'isDeleted' => \common\models\Tma::IS_DELETED_NO,
            'joinWithStudentSubject' => 'innerJoin'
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
        //return $this->redirect(['/registration/tma']);
        $eligible = $this->_checkTmaUploadEligibility();
        if(!$eligible){
           throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }  

        $subjectModel = StudentSubject::findByStudentId($this->_studentModel->id, [
            'subjectCode' => $subjectCode,
            'isToc' => StudentSubject::IS_TOC_NO,
            'inTmaReceived' => [StudentSubject::TMA_FEE_RECEIVED, StudentSubject::TMA_NOT_RECEIVE, null],
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
          
        ]);
        if(empty($subjectModel)){
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }

        // to check tma due date and pay late fee
        $current_block = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
        $current_academic_code = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        if ($current_block == Block::STREAM_1BLOCK_1_CODE) {
            $blockCode = Block::STREAM_1BLOCK_1_CODE;
            $previousAcademicCode = $current_academic_code - 1;
        }
        if ($current_block == Block::STREAM_1BLOCK_2_CODE) {
            $blockCode = Block::STREAM_1BLOCK_1_CODE;
            $previousAcademicCode = $current_academic_code;
        }
        $blockData = BlockDate::findByStreamCode(\common\models\Stream::STREAM_1CODE, [
            'blockCode' =>  $blockCode,
            'academicYearCode' => $previousAcademicCode,
            'isActive' => 1
        ]);
        $currentDateTime = date('Y-m-d H:i:s');
        $tmaReceivingEndDateTime = date('Y-m-d 24:00:00', strtotime($blockData['tma_receiving_end_date']));
        $tma_receiving_start_dateTime = date('Y-m-d 00:00:00', strtotime($blockData['tma_receiving_start_date']));

        //to show tma end date only in AppException
        $tmaReceivingEndDate = date('d-m-Y', strtotime($blockData['tma_receiving_end_date']));
        //to show tma end date only in AppException
        
        if ($currentDateTime > $tmaReceivingEndDateTime && $subjectModel['tma_received'] != StudentSubject::TMA_FEE_RECEIVED) {
            throw new \components\exceptions\AppException("Sorry, Currently we are not allowing you to upload Tma. \n As due date to upload tma was - [".$tmaReceivingEndDate."]\n To upload tma pay tma late fee",0,0,null,true);
        }
        elseif(( $currentDateTime >= $tma_receiving_start_dateTime && $currentDateTime <= $tmaReceivingEndDateTime) || ($currentDateTime > $tmaReceivingEndDateTime && $subjectModel['tma_received'] == StudentSubject::TMA_FEE_RECEIVED )){

            if(($currentDateTime > $tmaReceivingEndDateTime && $subjectModel['tma_received'] == StudentSubject::TMA_FEE_RECEIVED )){

                $hasSubjectFees = false;

                //to check tma late fee paid for current year or not
                $studentFeesModel = StudentFee::findByStudentId($this->_studentModel->id, [
                    'module' => StudentFee::MODULE_TMA_FEE,
                    'payStatus' => StudentFee::STATUS_PAID,
                    'resultCount' => ModelCache::RETURN_ALL,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);

                foreach($studentFeesModel as $feeModel){
                    if ($feeModel['created_on'] > strtotime($tmaReceivingEndDateTime)){
                        $otherDetails = \yii\helpers\Json::decode($feeModel['other_details']);
                        if(in_array($subjectCode, $otherDetails['selectedSubjects'])){
                            $hasSubjectFees = true;
                            break;
                        }
                    }
                }


                if(!$hasSubjectFees){
                    throw new \components\exceptions\AppException("2Sorry, Currently we are not allowing you to upload Tma. \n As due date to upload tma was - [".$tmaReceivingEndDate."]\n To upload tma pay tma late fee",0,0,null,true);
                }


                if ($hasSubjectFees) {
                    
                    $studentSubject = StudentSubject::findByStudentId($this->_studentModel->id, [
                        'subjectCode' => $subjectCode,
                        'isToc' => StudentSubject::IS_TOC_NO,
                        'isTmaReceived' => StudentSubject::TMA_FEE_RECEIVED,
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT 
                      
                    ]);
                    if (empty($studentSubject)){
                        throw new \components\exceptions\AppException("Sorry, Currently we are not allowing you to upload Tma. \n As due date to upload tma was - [".$tmaReceivingEndDate."]\n To upload tma pay tma late fee",0,0,null,true);
                    }
                }
                
            }

            $model = new \frontend\models\UploadTmaForm;

            $model->status = \common\models\StudentSubjectTmaLog::TMA_UPLOAD;
            
            $model->subject_code = $subjectCode;
            $model->studentId = $this->_studentModel->id;
            
            
            $tmaPapers = \common\models\Tma::findBySubjectCode($subjectCode, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
                'resultCount' => ModelCache::RETURN_ALL,
                'isVerified' => \common\models\Tma::IS_VERIFIED_YES,
                'isDeleted' => \common\models\Tma::IS_DELETED_NO,
            ]);
            
            if(empty($tmaPapers)){
                throw new \components\exceptions\AppException('No TMA available', 403);
            }
            
            // echo '<pre>';
            // print_r($tmaPapers);die;

            if (Yii::$app->request->isPost && !empty($subjectCode) &&  $model->load(Yii::$app->request->post()) ) {
            
                $mediumCode = Yii::$app->request->post('mediumCode');
                $model->mediumCode = !empty($mediumCode) ? $mediumCode : ''; 
                $model->subject_code = $subjectCode;
                $model->tma_papers = UploadedFile::getInstance($model, 'tma_papers');
                $model->studentId = $this->_studentModel->id;
                $academicYearCode = Yii::$app->request->post("academicYearCode");
                $model->academicYearCode = $academicYearCode;
                
                if ($model->validate() && $model->save()) {               
                    $this->setSuccessMessage("Tma uploaded successfully.");
                    return $this->redirect(\yii\helpers\Url::toRoute(['/home/dashboard']));
                } else {
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));    
                }
            } 
        }
        return $this->render('view-and-upload-tma',[
            'tmaPapers' => $tmaPapers,
            'model' => $model
        ]);
        
    }
    
    private function _checkTmaUploadEligibility(){
        $eligible = false;
        $student_block = $this->_studentModel->block_code;
        $student_academic_year = $this->_studentModel->academic_year_code;
        $current_academic_code = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        $current_block = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
        $eligible_year = $current_academic_code - 5;
        if ($current_block == Block::STREAM_1BLOCK_1_CODE) {
            $blockCode = Block::STREAM_1BLOCK_1_CODE;
            $previousAcademicCode = $current_academic_code - 1;
        }
        if ($current_block == Block::STREAM_1BLOCK_2_CODE) {
            $blockCode = Block::STREAM_1BLOCK_1_CODE;
            $previousAcademicCode = $current_academic_code;
        }
        
        if($student_academic_year == $current_academic_code && $student_block == $blockCode ){
            $eligible = true;
        }
        
        if($student_academic_year < $current_academic_code && $student_academic_year > $eligible_year){
            $eligible = true;
        }
        
        if($student_academic_year == $eligible_year && $student_block == $current_block){
            $eligible = true;
        }
        
        if($this->_studentModel->stream_code != \common\models\Stream::STREAM_1CODE){
            $eligible = false;
        }
        if($this->_studentModel->application_status != Student::APPLICATION_STATUS_APPROVED){
            $eligible = false;
        }
        
        return $eligible;
    }

    public function actionDownload()
    {
        $eligible = $this->_checkTmaUploadEligibility();
        if(!$eligible){
           throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }  
        //$studentSubject = \common\models\StudentSubject::getStudentSubject($this->_studentModel->id);
        //print_r($studentSubject);die;
        $params = [
            'inTmaReceived' => [StudentSubject::TMA_NOT_RECEIVE, StudentSubject::TMA_FEE_RECEIVED, null],
            'studentId' => $this->_studentModel->id,
            'academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
            'isVerified' => \common\models\Tma::IS_VERIFIED_YES,
            'isDeleted' => \common\models\Tma::IS_DELETED_NO,
            'joinWithStudentSubject' => 'innerJoin'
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

        return $this->render('download', [
            'tma' => $result,
            'model' => $model
                    
        ]);
    }
    
}
