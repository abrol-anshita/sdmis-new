<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use common\models\caching\ModelCache;
use \common\models\Tma;
use yii\web\UploadedFile;
use common\models\AuthItem;

/**
 * Description of TmaController
 *
 * @author Hp
 */
class TmaController extends AdminController
{
    
    public function beforeAction($action)
    {
        

        if (!Yii::$app->user->hasModulePermission(AuthItem::TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::TMA_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \backend\models\search\TmaSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionVerifyTma($guid)
    {
        if (!Yii::$app->user->can(AuthItem::TMA_VERIFY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            
            $model = $this->__TmaModel($guid);
            $status = ($model->is_verified == Tma::IS_VERIFIED_YES) ? Tma::IS_VERIFIED_NO : Tma::IS_VERIFIED_YES;
            $model->is_verified = $status;
            $model->save(TRUE, ['is_verified']);

            $this->setSuccessMessage('Tma verified successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionActiveTma($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ACTIVE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            
            $model = $this->__TmaModel($guid);
            $status = ($model->is_active == Tma::IS_ACTIVE_YES) ? Tma::IS_ACTIVE_NO : Tma::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            $this->setSuccessMessage('Tma Active Successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    private function __TmaModel($guid = NULL, $id = NULL)
    {
        try {
            $function = (!empty($guid)) ? 'findByGuid' : 'findById';
            $param = (!empty($guid)) ? $guid : $id;
            $model = Tma::{$function}($param, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return $model;
    }

    public function actionUploadTma($course = null)
    {
        if (!Yii::$app->user->can(AuthItem::UPLOAD_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchParam = \Yii::$app->request->queryParams;
        if(!empty($searchParam['TmaSearch']['course_code'])){
            $course = $searchParam['TmaSearch']['course_code'];
        }
        $params = [
            // 'isPractical' => \common\models\Subject::IS_PRACTICAL_NO,
            'courseCode' => $course
        ];

        $academicYear = \common\models\AcademicYear::getAcademicYears([
            'isActive' => 1
        ]);

        if(empty($academicYear)){
            throw new \components\exceptions\AppException('No Academic Year currently active.');
        }
     
        //$languageSubjects = \common\models\Subject::getSubjectDropdown($course, $params);
        
        $languageSubjects = \common\models\Subject::getLanguageSubject($params);
        $mediumSubjects = \common\models\Subject::getMediumSubject($params);
        $mediums = $this->getCourseMediums($course);

        $model = new \backend\models\UploadTmaForm;
        
        if (Yii::$app->request->isPost) {
            
            if ($model->load(Yii::$app->request->post()) ) {
                
                $model->academic_year_code = array_values($academicYear)[0];
                if($model->save()){
                    $this->setSuccessMessage('Tma uploaded successfully.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['tma/index']));
                }
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        
        return $this->render('upload-tma', [
                    'model' => $model,
                    'languageSubjects' => $languageSubjects,
                    'mediumSubjects' => $mediumSubjects,
                    'mediums' => $mediums,
                    'course' => $course,
        ]);
    }

    private function getCourseMediums($course){
        $params = [
            'resultCount' => 'all',  
        ];
        $courseModel = \common\models\CourseMedium::findByCourseCode($course, $params);
        $mediumCodes = !empty($courseModel) ? \yii\helpers\ArrayHelper::getColumn($courseModel,'medium_code',false) : [];

        // echo '<pre>';print_r([$course]);die;

        $mediums = \common\models\Medium::findByCode(array_unique($mediumCodes),[
            'selectCols' => [
                'code',
                'name'
            ],
            'resultCount' => 'all',
        ]);
        $mediums = !empty($mediums) ? \yii\helpers\ArrayHelper::map($mediums, 'code','name') : [];
        
        $mediumList = [];
        foreach($courseModel as $key => $var){
            $mediumList[$var['medium_code']] = ( !empty($mediums[ $var['medium_code'] ]) ? $mediums[ $var['medium_code'] ] : '');
        }
        return $mediumList;
    }

}
