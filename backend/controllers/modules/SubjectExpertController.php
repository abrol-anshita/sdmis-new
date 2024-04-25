<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\AuthItem;

/**
 * Description of VerifierController
 *
 * @author Pawan Kumar
 */
class SubjectExpertController extends StudentController
{
    protected $subjectExpertModel = NULL;
    public function beforeAction($action)
    {
        
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_SUBJECT_EXPERT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasSubjectExpertRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $subjectExpertModel = \common\models\SubjectExpert::findByUserId(Yii::$app->user->id);
        if ($subjectExpertModel == NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->subjectExpertModel = $subjectExpertModel;
        $this->subjectExpertId = $subjectExpertModel['id'];
        return parent::beforeAction($action);
    }
    
    public function actionTmaListing()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_TMA_LISTING)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if ($this->subjectExpertModel['status'] == 0) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->subject_expert_id = $this->subjectExpertId;
       
        $dataProvider = $searchModel->subject_expert_search(\Yii::$app->request->queryParams);
        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUnAllocateStudentTma()
    {
        if (!Yii::$app->user->can(AuthItem::UN_ALLOCATE_STUDENT_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasSubjectExpertRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $enrollmentNo = Yii::$app->request->post('enrollmentNo');
        $subjectCode = Yii::$app->request->post('subjectCode');

        if (empty($enrollmentNo || $subjectCode)) {
            throw new \components\exceptions\AppException("Missing Required Parameters");
        }

        $studentModel = \common\models\Student::findByEnrollment($enrollmentNo);
        $studentId = $studentModel['id'];

        $studentSubjectModel = \common\models\StudentSubject::findByStudentId($studentId,[
            'subjectCode' => $subjectCode,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentSubjectModel)) {
            throw new \components\exceptions\AppException("Oops..!! Some issue found. Cant able to Un-Allocate Student TMA");
        }
        try {

            
            $studentSubjectModel->subject_expert_id = NULL;
            $studentSubjectModel->subject_expert_detail_id = NULL;
            $studentSubjectModel->tma_allocation_status = 0;
            $studentSubjectModel->modified_by = Yii::$app->user->id;
            $studentSubjectModel->modified_on = time();

            if($studentSubjectModel->save(TRUE, ['subject_expert_id', 'subject_expert_detail_id','tma_allocation_status', 'modified_by', 'modified_on'])){
                $loggingParams = [
                    'student_id' => $studentId,
                    'status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_UNALLOCATED,
                    'subject_code' => $subjectCode,
                    'media_id' => $studentSubjectModel['tma_media_id'],
                    'academic_year_code' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
                    'subject_expert_id' => Yii::$app->user->id,
                    'block_code' => \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE),
                    
                ];
                if((new \common\models\StudentSubjectTmaLog())->saveLog($loggingParams)){
                    return \components\Helper::outputJsonResponse(['success' => 1]);
                }else{
                    print_r($studentSubjectModel->errors);exit;
                }
            }
       
            
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
}
