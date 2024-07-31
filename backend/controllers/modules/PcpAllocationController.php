<?php

namespace backend\controllers\modules;

use backend\controllers\AdminController;
use backend\models\PcpCentreAllocation;
use common\models\Course;
use common\models\PcpStudyCentreAllocation;
use common\models\Regional;
use common\models\search\PcpAllocationSearch;
use common\models\Stream;
use common\models\StudyCenter;
use common\models\Block;
use common\models\caching\ModelCache;
use common\models\PcpCalendar;
use common\models\AuthItem;
use components\Security;
use Yii;

class PcpAllocationController extends AdminController {

    private $regionalCenterCode;

    public function beforeAction($action) {
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if (!Yii::$app->user->hasAdminRole() && ($userConnection == NULL || empty($userConnection['regional_code']))) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCenterCode = $userConnection['regional_code'];
        }
        
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_PCP)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex() {
        if (!Yii::$app->user->can(AuthItem::PCP_ALLOCATION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        Yii::$app->db->createCommand("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))")->execute();
        //if(!Yii::$app->user->hasAdminRole()){
        $blockDateData = \common\models\Block::getActiveBlockDate(Stream::STREAM_1CODE);
      
        if (empty($blockDateData)) {
            throw new \components\exceptions\AppException("There is no acive Block");
        }

        $searchModel = new PcpAllocationSearch;
        $searchModel->regional_center_code = $this->regionalCenterCode;
        // $searchModel->block_code;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);

        // }
    }

    public function actionBulkAssign($guid, $course) 
    {
        if (!Yii::$app->user->can(AuthItem::PCP_BULK_ASSIGN)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new PcpCentreAllocation();

        $studyCentre = StudyCenter::findByGuid($guid);
        $params = [
            'studyCentreId' => $studyCentre['id'],
        ];
        $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        $academicYear = \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        if ($activeBlock == Block::STREAM_1BLOCK_2_CODE) {
                $blockCode = Block::STREAM_1BLOCK_1_CODE;
        }else{
             $blockCode = Block::STREAM_1BLOCK_2_CODE;
             $academicYear = $academicYear - 1;
        }
        $allocationModel = \common\models\PcpStudyCentreAllocation::findByStudyCentreId($studyCentre['id'], [
                    'academicYearCode' => $academicYear,
                    'blockCode' => $blockCode,
                    'courseCode' => $course,
        ]);
        if (!empty($allocationModel)) {
            $model->loadModelData($params);
        }

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->bulkSave($params);
            if (!empty($model->url)) {
                return $this->redirect($model->url);
            }
            return $this->redirect(['index']);
        }
        return $this->render('partials/_bulk-form', [
                    'model' => $model,
                    'studyCentre' => $studyCentre,
                    'course' => $course,
        ]);
    }

    public function actionGetStudyCentre() {
        
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $postParams = Yii::$app->request->post();

        if (empty($postParams) || empty($postParams['guid']) || empty($postParams['districtCode'])) {
            throw new \components\exceptions\AppException('Invalid Parameters passed');
        }
        

        $guid = Security::cryptoAesDecrypt($postParams['guid'], Yii::$app->params['hashKey']);
        $districtCode = Security::cryptoAesDecrypt($postParams['districtCode'], Yii::$app->params['hashKey']);
        $courseCode = Security::cryptoAesDecrypt($postParams['courseCode'], Yii::$app->params['hashKey']);

        $studyCentre = StudyCenter::findByGuid($guid);
        $params = [
            'studyCenterCategory' => StudyCenter::CATEGORY_ACADEMIC,
            'status' => 1,
            'districtCode' => $districtCode,
        ];
        if (!empty($courseCode)) {
            $params['joinWithStudyCenterCourse'] = 'innerJoin';
            $params['course'] = $courseCode;
        }

        if (!empty($studyCentre['is_science']) && $courseCode == Course::SENIOR_SECONDARY) {
            $params['isScience'] = 1;
        }
        if (!empty($studyCentre['jail'])) {
            $params['isJail'] = 1;
        }
        $params['studyCenterCategory'] = StudyCenter::CATEGORY_ACADEMIC;
        $studyCenters = StudyCenter::getStudyCenterWithAddressDropdown($params);
        if (empty($studyCenters)) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }

//        if(!empty($studyCentre['is_active'])){
//            $studyCenters = [$studyCentre['id'] => 'Self'] + $studyCenters;
//        }

        $templates = $this->renderPartial('partials/_drop_down.php', ['data' => $studyCenters, 'prompt' => 'Select PCP Centre']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $templates]);
    }

    public function actionAutoAllocate() {
        if (!Yii::$app->user->can(AuthItem::PCP_AUTO_ALLOCATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
            $academicYear = \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            if ($activeBlock == Block::STREAM_1BLOCK_2_CODE) {
                    $blockCode = Block::STREAM_1BLOCK_1_CODE;
            }else{
                 $blockCode = Block::STREAM_1BLOCK_2_CODE;
                 $academicYear = $academicYear - 1;
            }
            
            $regionalCode = '';
            // Get Jail & Saied AIs
            $params['selectCols'] = ['id', 'guid', 'study_center_type', 'code', 'course_code'];
            $params['joinWithStudyCenterCourse'] = 'innerJoin';
            if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole()) {
                $params['regionalCenterCode'] = $this->regionalCenterCode;
                $regionalCode = $this->regionalCenterCode;
            }
            $studyCenterTypes = [StudyCenter::TYPE_IS_JAIL, StudyCenter::TYPE_IS_SAIED];
            $specialStudyCentres = StudyCenter::findByStudyCenterType($studyCenterTypes, $params);
            $specialStudyCentres = \yii\helpers\ArrayHelper::getColumn($specialStudyCentres, 'id');
            
            //Getting Active Study Centres with Strength > 50
           
            $activeStudyCentres = PcpStudyCentreAllocation::getActiveStudyCentres($academicYear, $blockCode,$regionalCode);
            $activeStudyCentres = \yii\helpers\ArrayHelper::getColumn($activeStudyCentres, 'id');
            $eligibleStudyCentres = \yii\helpers\ArrayHelper::merge($specialStudyCentres, $activeStudyCentres);
            //print_r($eligibleStudyCentres);exit;
           // $eligibleStudyCentres = [ 52355 , 52382, 376];
            //Get Previous block for PCP Allocation
           
            foreach ($eligibleStudyCentres as $studyCentreId) {
                
                $queryParams = [
                    'academic_year_code' => $academicYear,
                    'block_code' => $blockCode
                ];
                
                $allocationModel = \common\models\PcpStudyCentreAllocation::findByStudyCentreId($studyCentreId, [
                            'academicYearCode' => $academicYear,
                            'blockCode' => $blockCode,
                           
                ]);
              
                if(empty($allocationModel)){
                     $model = new PcpStudyCentreAllocation();

                    //10th Auto Allocation
                    $sec = $queryParams;
                    $sec['study_centre_id'] = $studyCentreId;
                    $sec['pcp_centre_id'] = $studyCentreId;
                    $sec['course_code'] = Course::SECONDARY;
                    $model->saveRecord($sec);

                    // 12th Auto Allocate
                    $srSecFormative = $queryParams;

                    $srSecFormative['study_centre_id'] = $studyCentreId;
                    $srSecFormative['pcp_centre_id'] = $studyCentreId;
                    $srSecFormative['course_code'] = Course::SENIOR_SECONDARY;

                    $model->saveRecord($srSecFormative);
                }
            }
            $transaction->commit();
            
//            $consoleController =  new \console\controllers\ScriptController('console', Yii::$app); 
//            $consoleController->runAction('update-pcp-centre',[$eligibleStudyCentres, $blockCode]);
            $this->setSuccessMessage('Auto Allocation done successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1,]);
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    
     public function actionUpdateStudent() 
     {
        if (!Yii::$app->user->can(AuthItem::PCP_UPDATE_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
             $academicYear = \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            if ($activeBlock == Block::STREAM_1BLOCK_2_CODE) {
                    $blockCode = Block::STREAM_1BLOCK_1_CODE;
            }else{
                 $blockCode = Block::STREAM_1BLOCK_2_CODE;
                 $academicYear = $academicYear - 1;
            }
           
            $regionalCode = '';
            // Get Jail & Saied AIs
            $params['selectCols'] = ['id', 'guid', 'study_center_type', 'code', 'course_code'];
            $params['joinWithStudyCenterCourse'] = 'innerJoin';
            if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole()) {
                $params['regionalCenterCode'] = $this->regionalCenterCode;
                $regionalCode = $this->regionalCenterCode;
            }
            $studyCenterTypes = [StudyCenter::TYPE_IS_JAIL, StudyCenter::TYPE_IS_SAIED];
            $specialStudyCentres = StudyCenter::findByStudyCenterType($studyCenterTypes, $params);
            $specialStudyCentres = \yii\helpers\ArrayHelper::getColumn($specialStudyCentres, 'id');
            
            //Getting Active Study Centres with Strength > 50
           
            $activeStudyCentres = PcpStudyCentreAllocation::getActiveStudyCentres($academicYear, $blockCode,$regionalCode);
            $activeStudyCentres = \yii\helpers\ArrayHelper::getColumn($activeStudyCentres, 'id');
            $eligibleStudyCentres = \yii\helpers\ArrayHelper::merge($specialStudyCentres, $activeStudyCentres);
            //print_r($eligibleStudyCentres);exit;
           // $eligibleStudyCentres = [ 52355 , 52382, 376];
           $consoleController =  new \console\controllers\ScriptController('console', Yii::$app); 
           $consoleController->runAction('update-pcp-centre',[$eligibleStudyCentres, $blockCode]);
           
            $transaction->commit();
            $this->setSuccessMessage('Student Updation done successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1,]);
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionHallTicket($guid)
    {
        if (!Yii::$app->user->can(AuthItem::PCP_HALL_TICKET)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = \common\models\Student::findByGuid($guid,[
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        
        $data = PcpCalendar::hallTicket($model);
        // echo '<pre>';
        // print_r($data['list']);die;
        $this->layout = false;
        return $this->render('@common/views/receipt/pcp-hall-ticket', [
                    'modal' => $model,
                    'photo' => $data['photo'],
                    'list' => $data['list'],
                    'qrAction' => '/student/qrcode'
        ]);
    }

}
