<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\StudyCenter;
use common\models\caching\ModelCache;
use backend\controllers\AdminController;
use common\models\AcademicYear;
use common\models\Block;
use common\models\Stream;
use common\models\StudyCenterDatesheet;
use yii\web\UploadedFile;
use Exception;
use common\models\AuthItem;

/**
 * Description of StudyCenterDatesheetController
 *
 * @author Jasbeer Singh
 */
class StudyCenterDatesheetController extends AdminController
{

    protected $regionalCenterCode = NULL;
    protected $studyCenterId = NULL;
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterRole()){
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE_DATESHEET)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if (Yii::$app->user->hasRegionalCenterRole()){
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
        }
        if (Yii::$app->user->hasStudyCenterRole()){
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->studyCenterId = $userConnectionModel['study_center_id'];
        }
       
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_DATESHEET_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\StudyCenterDatesheetSearch();
        $searchModel->regionalCenterCode = $this->regionalCenterCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'regionalCenterCode' => $this->regionalCenterCode,
            'studyCenterId' => $this->studyCenterId,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_DATESHEET_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if (!Yii::$app->user->isObeStudyCenter()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $blockDate = \common\models\Block::getActiveBlockDate(Stream::STREAM_5CODE);
        if (empty($blockDate)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'No active block exist'));
        }
        $currentDate = date('Y-m-d');
        if ( $currentDate < $blockDate['datesheet_upload_start_date'] || $currentDate > $blockDate['datesheet_upload_end_date']) {
            throw new \components\exceptions\AppException(Yii::t('app', 'No active block for datesheet upload exist'));
        }
        $academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_5CODE);

        if ($guid !== NULL) {
            $model = $this->findByModel($guid);
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new StudyCenterDatesheet();
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }
        if (Yii::$app->request->isPost) {
            // $postData = Yii::$app->request->post();
            $model->study_center_id = $this->studyCenterId;
            $model->academic_year_code = $academic_year_code;
            $model->stream_code = Stream::STREAM_5CODE;
            $model->block_code = Block::STREAM_5BLOCK_1_CODE;
            $model->datesheet_media = UploadedFile::getInstance($model, 'datesheet_media');
            $model->media_id = $model->uploadFile($model->datesheet_media)['orig'];
            
            if ($model->validate()) {
                if($model->save()){
                    $this->setSuccessMessage('Study center datesheet saved successfully.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['study-center-datesheet/index']));
                }
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }
}
