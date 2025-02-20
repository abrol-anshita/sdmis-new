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

    public function actionDownload()
    {
        $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee(\common\models\Stream::STREAM_1CODE);
        if(empty($blockData)){ 
            throw new \components\exceptions\AppException('TMA Uploading has been stopped', 403);
        } 
        $eligible = $this->_checkTmaUploadEligibility($blockData);
        if(!$eligible){ 
           throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }   
      
        $model = $this->_getStudentAllTmaAvailable($blockData);
        if(empty($model)) {
           $this->setErrorMessage("Sorry, You cannot download Tma as there is no Assignments Available");
           return $this->redirect(\yii\helpers\Url::toRoute(['/home/dashboard'])); 
        }

        $result = []; 
        foreach($model as $tma){ 
            $subjectCode = $tma->subjectCode->code;
            $result[$subjectCode][] = $tma;
        } 

        return $this->render('download', [
            'tma' => $result,
            'model' => $model,
            'tmaDueDate' => $blockData['tmaEndDate']
                    
        ]);
    }
    
    public function actionIndex()
    {
        $blockData = \common\models\BlockDate::getActiveTmaBlock(\common\models\Stream::STREAM_1CODE);
        if(empty($blockData)){

            //Process to check tma late fee paid or not
            $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee(\common\models\Stream::STREAM_1CODE);
            //print_r($blockData);exit;
            if(empty($blockData)){
                throw new \components\exceptions\AppException('TMA Uploading has been stopped', 403);
            }else{
                $subjectModelForLateFee = StudentSubject::findByStudentId($this->_studentModel->id, [ 
                    'isTmaReceived' => StudentSubject::TMA_FEE_RECEIVED,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
                    'resultCount' => ModelCache::RETURN_ALL,
                ]);
                //print_r($subjectModelForLateFee);exit;
                if(empty($subjectModelForLateFee)){
                     $eligible = $this->_checkTmaUploadEligibility($blockData); 
                   // throw new \components\exceptions\AppException('TMA Uploading has been stopped', 403);
                }else{
                    $eligible = true;
                }
            }
            
        }
       // $eligible = $this->_checkTmaUploadEligibility($blockData); 
       // print_r($eligible);exit;
        if(!$eligible){
           throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }  
        
        $model = $this->_getStudentAllTmaAvailable($blockData); 
       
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
            'model' => $model,
            'tmaDueDate' => $blockData['tmaEndDate']
                    
        ]);
    }
    
	
    public function actionViewAndUploadTma($subjectCode)
    {
//        $blockData = \common\models\BlockDate::getActiveTmaBlock(\common\models\Stream::STREAM_1CODE);
//        if(empty($blockData)){
//            throw new \components\exceptions\AppException('TMA Uploading has been stopped', 403);
//        }
        
        $blockData = \common\models\BlockDate::getActiveTmaBlock(\common\models\Stream::STREAM_1CODE);
        if(empty($blockData)){

            //Process to check tma late fee paid or not
            $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee(\common\models\Stream::STREAM_1CODE);
            //print_r($blockData);exit;
            if(empty($blockData)){
                throw new \components\exceptions\AppException('TMA Uploading has been stopped', 403);
            }else{
                $subjectModelForLateFee = StudentSubject::findByStudentId($this->_studentModel->id, [ 
                    'isTmaReceived' => StudentSubject::TMA_FEE_RECEIVED,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
                    'resultCount' => ModelCache::RETURN_ALL,
                ]);
                //print_r($subjectModelForLateFee);exit;
                if(empty($subjectModelForLateFee)){
                     $eligible = $this->_checkTmaUploadEligibility($blockData); 
                    // print_r($eligible);exit;
                   // throw new \components\exceptions\AppException('TMA Uploading has been stopped', 403);
                }else{
                    $eligible = true;
                }
            }
            
        }
        if(!$eligible){ 
           throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        } 
        // get uploaded TMA by Admin 
        $tmaPapers = $this->_getTmaAvailable($subjectCode, $blockData);
        if(empty($tmaPapers)){ 
            throw new \components\exceptions\AppException('No TMA available', 403);
        } 
        
        // Check Student Eligibilty to upload TMA
       // $eligible = $this->_checkTmaUploadEligibility($blockData); 
        
      
        
        // Check Student eligible to upload TMA for particular subject only if not uploaded 
        $subjectModel = StudentSubject::findByStudentId($this->_studentModel->id, [ 
            'subjectCode' => $subjectCode, 
            'isToc' => StudentSubject::IS_TOC_NO,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
            'inTmaEvaluated' => [
                StudentSubject::TMA_EVALUATION_STATUS_PENDING,
                null
            ],
            'tmaReuploadCheckCondition' => [
                'inTmaReceived' => [
                    StudentSubject::TMA_NOT_RECEIVE, 
                    StudentSubject::TMA_FEE_RECEIVED, 
                    null
                ],
                'tmaUploadDateDaysCheck' => 7,
                'inTmaReceivedForDateCheck' => [
                    StudentSubject::TMA_UPLOADED_ONLINE, 
                    StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE, 
                ]
            ],
            //'isTmaReUploadDateNull' => true
        ]); 
       
        if(empty($subjectModel)){
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
       
        $currentDateTime = date('Y-m-d');

        //to show tma end date only in AppException
        $tmaReceivingEndDate = date('d-m-Y', strtotime($blockData['tmaEndDate']));
        //to show tma end date only in AppException
        
        // If Public Exam Fee Paid by previous year student
       if(is_array($eligible)){
           $eligibleSubjects = \yii\helpers\ArrayHelper::getColumn($eligible, 'subject_code');
           if(!in_array($subjectCode,$eligibleSubjects)){
               throw new \components\exceptions\AppException("Public Exam Fee not paid for this subject",0,0,null,false);
           } 
        }elseif(($currentDateTime < $blockData['tmaWithLateFeeEndDate'] && $subjectModel['tma_received'] == StudentSubject::TMA_FEE_RECEIVED )){
            $hasSubjectFees = $this->_checkTmaFeePaid($subjectCode, $blockData);
            if(!$hasSubjectFees){
                throw new \components\exceptions\AppException("Sorry, Currently we are not allowing you to upload Tma. \n As due date to upload tma was - [".$tmaReceivingEndDate."]\n To upload tma pay tma late fee",0,0,null,true);
            }
        }elseif($currentDateTime < $blockData['tmaStartDate']|| $currentDateTime > $blockData['tmaEndDate'] && $subjectModel['tma_received'] != StudentSubject::TMA_FEE_RECEIVED) {
            throw new \components\exceptions\AppException("Sorry, Currently we are not allowing you to upload Tma. \n As due date to upload tma was - [".$tmaReceivingEndDate."]\n To upload tma pay tma late fee",0,0,null,true);
        }
            
        

        $model = new \frontend\models\UploadTmaForm;

        $model->status = \common\models\StudentSubjectTmaLog::TMA_UPLOAD;

        $model->subject_code = $subjectCode;
        $model->studentId = $this->_studentModel->id;


        //Process for  Preview Tma directly on browse and then Final Submit
        if(Yii::$app->request->isPost && !empty($subjectCode) &&  $model->load(Yii::$app->request->post())){
           
            $mediumCode = Yii::$app->request->post('mediumCode');
            $model->mediumCode = !empty($mediumCode) ? $mediumCode : ''; 
            $model->subject_code = $subjectCode;
            $model->tma_papers = UploadedFile::getInstance($model, 'tma_papers');
            $model->studentId = $this->_studentModel->id;
            $model->academicYearCode = $blockData['academicYearCode'];
            $model->blockCode = $blockData['blockCode'];
            if ($model->validate() && $model->save()) {               
                $this->setSuccessMessage("Tma uploaded successfully.");
                return $this->redirect(\yii\helpers\Url::toRoute(['/home/dashboard']));
            } else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));    
            }
        }  
        
        return $this->render('view-and-upload-tma',[
            'tmaPapers' => $tmaPapers,
            'model' => $model,
            'tmaDueDate' => $blockData['tmaEndDate'],
            'subjectModel' => $subjectModel
        ]);
        
    }
    
    /**
     * To check if TMA is uploaded by Admin
     * @param type $subjectCode 
     * @param type $blockData
     * @return type
     */
    private function _getTmaAvailable($subjectCode, $blockData){
        $tmaPapers = \common\models\Tma::findBySubjectCode($subjectCode, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
            'resultCount' => ModelCache::RETURN_ALL,
            'isVerified' => \common\models\Tma::IS_VERIFIED_YES,
            'isDeleted' => \common\models\Tma::IS_DELETED_NO,
            'isActive' => \common\models\Tma::IS_ACTIVE_YES,
            'academicYearCode' => $blockData['academicYearCode']
        ]);
        return $tmaPapers;
    }
    
    /**
     * To check if TMA Fee Paid in the current session for the subject
     * @param type $subjectCode
     * @param type $blockData
     * @return boolean
     */
    private function _checkTmaFeePaid($subjectCode, $blockData){
        $hasSubjectFees = false;

        //to check tma late fee paid for current year or not
        $studentFeesModel = StudentFee::findByStudentId($this->_studentModel->id, [
            'module' => StudentFee::MODULE_TMA_FEE,
            'payStatus' => StudentFee::STATUS_PAID,
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
       
        foreach($studentFeesModel as $feeModel){
            if ($feeModel['created_on'] < strtotime($blockData['tmaWithLateFeeEndDate'])){
                $otherDetails = \yii\helpers\Json::decode($feeModel['other_details']);
                if(in_array($subjectCode, $otherDetails['selectedSubjects'])){
                    $hasSubjectFees = true;
                    break;
                }
            }
        }
        return $hasSubjectFees;

//        if(!$hasSubjectFees){
//            throw new \components\exceptions\AppException("2Sorry, Currently we are not allowing you to upload Tma. \n As due date to upload tma was - [".$tmaReceivingEndDate."]\n To upload tma pay tma late fee",0,0,null,true);
//        }
//
//
//        if ($hasSubjectFees) {
//
//            $studentSubject = StudentSubject::findByStudentId($this->_studentModel->id, [
//                'subjectCode' => $subjectCode,
//                'isToc' => StudentSubject::IS_TOC_NO,
//                'isTmaReceived' => StudentSubject::TMA_FEE_RECEIVED,
//                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT 
//
//            ]);
//            if (empty($studentSubject)){
//                throw new \components\exceptions\AppException("Sorry, Currently we are not allowing you to upload Tma. \n As due date to upload tma was - [".$tmaReceivingEndDate."]\n To upload tma pay tma late fee",0,0,null,true);
//            }
//        }
    }
    
    
   
    
    /**
     * Check if student is eligible to upload TMA
     * @param type $blockData
     * @return boolean
     */
    private function _checkTmaUploadEligibility($blockData){
        $eligible = false;
        $student_block = $this->_studentModel->block_code;
        $student_academic_year = $this->_studentModel->academic_year_code;
        $prev_student = false;
        
        $current_tma_academic_year = $blockData['academicYearCode'];
        $eligible_year = $current_tma_academic_year - 5;
        $current_tma_block = $blockData['blockCode'];
        $currentDateTime = date('Y-m-d H:i:s');
        $tmaEndDate = date('Y-m-d 23:59:59', strtotime($blockData['tmaEndDate']));
        $tmaEndDateWithLateFee = date('Y-m-d 23:59:59', strtotime($blockData['tmaWithLateFeeEndDate']));
      
        if($currentDateTime > $tmaEndDateWithLateFee){
             $eligible = false;
             return $eligible;
        }
        
        if($student_academic_year == $current_tma_academic_year && $student_block == $current_tma_block ){
            $eligible = true;
        }
        
        if($student_academic_year == $current_tma_academic_year && $student_block != $current_tma_block ){
             $prev_student = true;
        }
        
        if($student_academic_year == $eligible_year && $student_block == $current_tma_block){
            $prev_student = true;
        }
        
        if($student_academic_year < $current_tma_academic_year && $student_academic_year > $eligible_year){
            $prev_student = true;
        }
        
        if($this->_studentModel->stream_code != \common\models\Stream::STREAM_1CODE){
            $eligible = false;
            return $eligible;
        }
        if($this->_studentModel->application_status != Student::APPLICATION_STATUS_APPROVED){
            $eligible = false;
            return $eligible;
        }
        
        // Check if exam Fee paid by previous year student
        if($prev_student){
            $params['academicYearCode'] = $blockData['examYear'];
            $params['blockCode'] = $blockData['blockCode'];
            $params['resultCount'] = ModelCache::RETURN_ALL;
            $params['inTmaReceived'] = [StudentSubject::TMA_FEE_RECEIVED, StudentSubject::TMA_NOT_RECEIVE, null];
            $params['selectCols'] = ['student_id', 'subject_code'];
            $params['joinWithStudentSubject'] = 'innerjoin';
            $studentExamSubjects = \common\models\StudentExamSubject::findByStudentId($this->_studentModel->id, $params );
            if(!empty($studentExamSubjects)){
                return $studentExamSubjects;
            }
        }
       
       
        if($currentDateTime < $tmaEndDateWithLateFee && !$eligible){
            $eligible = $this->_checkTmaLateFeePaid($blockData);
        }
        
       
        return $eligible;
    }
    
     private function _checkTmaLateFeePaid($blockData){
        $result = false;
       
        //to check tma late fee paid for current year or not
        $studentFeesModel = StudentFee::findByStudentId($this->_studentModel->id, [
            'module' => StudentFee::MODULE_TMA_FEE,
            //'createdOn' => strtotime($blockData['tmaStartDate']),
            'payStatus' => StudentFee::STATUS_PAID,
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(!empty($studentFeesModel)){
            $result = true;
        }
        
        return $result;
    }

    
    private function _getStudentAllTmaAvailable($blockData){
        
        $params = [ 
           'studentId' => $this->_studentModel->id, 
           'academicYearCode' => $blockData['academicYearCode'], 
           'isVerified' => \common\models\Tma::IS_VERIFIED_YES,
           'isActive' => \common\models\Tma::IS_ACTIVE_YES,
           'isDeleted' => \common\models\Tma::IS_DELETED_NO,
           'tmaReuploadCheckCondition' => [
                'inTmaReceived' => [
                    StudentSubject::TMA_NOT_RECEIVE, 
                    StudentSubject::TMA_FEE_RECEIVED, 
                    null
                ],
                'tmaUploadDateDaysCheck' => 7,
                'inTmaReceivedForDateCheck' => [
                    StudentSubject::TMA_UPLOADED_ONLINE, 
                    StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE
                ]
           ],
           'joinWithStudentSubject' => 'innerJoin' ,
           //'isTmaReUploadDateNull' => true
        ];

       $tmaPapers = \common\models\Tma::getAllTmaPapers($params);
       return $tmaPapers;
    }
    
}
