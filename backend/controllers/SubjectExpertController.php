<?php
namespace backend\controllers;

use backend\models\SubjectExpertForm;
use Yii;
use common\models\SubjectExpert;
use common\models\caching\ModelCache;
use common\models\Permission;
use yii\web\UploadedFile;
/**
 * Description of SubjectExpertController
 *
 * @author Pawan Kumar
 */
class SubjectExpertController extends AdminController
{
    protected $regionalCenterCode;
    protected $studyCenterId;
    public function beforeAction($action)
    {      
        if (Yii::$app->user->hasAdminRole() && Yii::$app->user->hasRegionalCenterRole() && Yii::$app->user->hasStudyCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (Yii::$app->user->hasRegionalCenterRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnection == NULL || empty($userConnection['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCenterCode = $userConnection['regional_code'];
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->studyCenterId = $userConnectionModel['study_center_id'];
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\SubjectExpertSearch;
        $searchModel->regionalCenterCode = $this->regionalCenterCode;
        $searchModel->studyCenterId = $this->studyCenterId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate($guid = null)
    {        
        $model = new \backend\models\SubjectExpertForm;
        if ($guid) {            
            $model->setScenario(SubjectExpertForm::SCENARIO_UPDATE);
        }
        
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->profile_media = UploadedFile::getInstance($model, 'profile_media');
            $model->aadhaar_media = UploadedFile::getInstance($model, 'aadhaar_media');
            $model->document_media = UploadedFile::getInstance($model, 'document_media');
            $model->employment_media = UploadedFile::getInstance($model, 'employment_media');
            try {    
                $model->validate();
                if(!empty($model->profile_media)){
                    $model->profile_media_id = $model->uploadFile($model->profile_media)['orig'];
                }
                if(!empty($model->aadhaar_media)){
                    $model->aadhaar_media_id = $model->uploadFile($model->aadhaar_media)['orig'];
                }
                if(!empty($model->document_media)){
                    $model->document_media_id = $model->uploadFile($model->document_media)['orig'];
                }
                if(!empty($model->employment_media)){
                    $model->employment_media_id = $model->uploadFile($model->employment_media)['orig'];
                }
                // echo "<pre>"; print_r($model); die;
                // $model->validate();
                $model->save($guid);
                return $this->redirect(\yii\helpers\Url::toRoute(['subject-expert/index']));
            }
            catch (\Exception $ex){
                throw new \components\exceptions\AppException("Sorry, Subject Expert cannot be save -" . $ex->getMessage());
            }            
        }
        if ($guid) {
            $subjectExpertModel = $this->findByModel($guid);
            if (!$subjectExpertModel) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid id'));
            }
            $model->setScenario(SubjectExpertForm::SCENARIO_UPDATE);
            $model->loadSubjectExpertDetail($subjectExpertModel->id);
            // echo '<pre>'; print_r($model);die;
        }
        return $this->render('create', ['model' => $model]);
    }
    
    public function actionDelete($guid)
    {
        try {

            $model = $this->findByModel($guid);
            if ($model->id === Yii::$app->user->id) {
                throw new \components\exceptions\AppException(Yii::t('app', 'self.account.delete'));
            }
            
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);
            $this->setSuccessMessage(Yii::t('app', 'success.delete', ['title' => 'SubjectExpert']));
            return $this->redirect(\yii\helpers\Url::toRoute(['subject-expet/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function findByModel($guid)
    {
        $model = SubjectExpert::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        return $model;
    }
    
    public function actionAutoLogin($guid)
    {
        $subjectExpert = $this->findByModel($guid);
        if(empty($user)){
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        Yii::$app->user->login($subjectExpert->user, 3600 * 24 * 30);
        return $this->redirect(\Yii::$app->homeUrl);
    }

    public function actionViewDetails($guid)
    {
        $model = $this->findByModel($guid);
        
        return $this->render('view_details', [
                    'model' => $model
        ]);
    }
}
