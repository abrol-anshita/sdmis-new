<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\traits;

use Yii;
use common\models\StudentStudyCenter;
use common\models\StudyCenterSeat;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use components\Security;

/**
 *
 * @author Pawan Kumar
 */
trait StudentStudyCenterTrait
{

    public function actionLoadStudyCenterModal()
    {
        if (!Yii::$app->user->can(AuthItem::LOAD_STUDY_CENTRE_MODAL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        // if (!Yii::$app->user->hasAdminRole() 
        //         && !Yii::$app->user->hasSubAdminRole()
        //         && !Yii::$app->user->hasMakerRole()
        //         && !Yii::$app->user->hasVerifierRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $encguid = Yii::$app->request->post('guid');
        $guid = Security::cryptoAesDecrypt($encguid, Yii::$app->params['hashKey']);
        $model = $this->__validateModelAndAccess($guid);
        
        $studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);


        $states = \common\models\location\State::getStateDropdown();


        $districts = [];
        if (isset($studentAddress['correspondenceAddress']['state_code'])) {
            $districts = \common\models\location\District::getDistrictDropdown(['stateCode' => $studentAddress['correspondenceAddress']['state_code']]);
        }

        $districtCode = '';
        if (isset($studentAddress['correspondenceAddress']['district_code'])) {
           $districtCode = $studentAddress['correspondenceAddress']['district_code'];
        }
        //$sheetAvailableStudyCenters = StudyCenterSeat::findAvailableStudyCenter($model->district_code, $model->block_code, $model->academic_year_code);
        $studyCenters = StudyCenterSeat::findAvailableStudyCenters($districtCode, $guid);
        //print_r($sheetAvailableStudyCenters);exit;
        //Get Student StudyCenter
        $params = [
            'orderBy' => [
                'student_study_center.perference' => SORT_ASC
            ],
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $studentStudyCenters = StudentStudyCenter::findByStudentId($model->id, $params);
        $template = $this->renderPartial('/layouts/partials/_study-center-modal', [
            'student' => $model,
            'selectedStudyCenters' => $studentStudyCenters,
            //'availableStudyCenters' => $sheetAvailableStudyCenters,
            'states' => $states,
            'districts' => $districts,
            'studyCenters' => $studyCenters,
            'studentAddress' =>$studentAddress
        ]);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionFindStudyCenter()
    {
        if (!Yii::$app->user->can(AuthItem::FIND_STUDY_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        //   if (!Yii::$app->user->hasAdminRole() 
        //         && !Yii::$app->user->hasSubAdminRole()
        //         && !Yii::$app->user->hasMakerRole()
        //         && !Yii::$app->user->hasVerifierRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $encguid = Yii::$app->request->post('guid');
        $encdistrictCode = Yii::$app->request->post('districtCode');

        $guid = Security::cryptoAesDecrypt($encguid, Yii::$app->params['hashKey']);
        $districtCode = Security::cryptoAesDecrypt($encdistrictCode, Yii::$app->params['hashKey']);
        if (empty($guid) || empty($districtCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $this->__validateModelAndAccess($guid);

        $district = \common\models\location\District::findByCode($districtCode);
        if (empty($district)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $studyCenters = StudyCenterSeat::findAvailableStudyCenters($districtCode, $guid);
        
        //Get Student StudyCenter
        $params = [
            'orderBy' => [
                'student_study_center.perference' => SORT_ASC
            ],
            'resultCount' => ModelCache::RETURN_ALL
        ];
        //$studentStudyCenters = StudentStudyCenter::findByStudentId($model->id, $params);
        
        $template = $this->renderPartial('/common/location/_dropdown.php', ['dropdownArr' => $studyCenters, 'prompt' => 'Select AI Center']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionSaveStudyCenter()
    {
        if (!Yii::$app->user->can(AuthItem::SAVE_STUDY_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        // if (!Yii::$app->user->hasAdminRole() 
        //         && !Yii::$app->user->hasSubAdminRole()
        //         && !Yii::$app->user->hasMakerRole()
        //         && !Yii::$app->user->hasVerifierRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['guid']) || empty($postParams['studyCenters'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $guid = Security::cryptoAesDecrypt($postParams['guid'], Yii::$app->params['hashKey']);
        $model = $this->__validateModelAndAccess($guid);

        try {

            $studentStudyCenter = StudentStudyCenter::findByStudentId($model->id, ['resultCount' => \common\models\caching\ModelCache::RETURN_ALL]);
            if (count($studentStudyCenter) >= 3) {
                throw new \components\exceptions\AppException('Oops! You have already allocated 3 AI centers');
            }

            $i = 1;
            foreach ($postParams['studyCenters'] as $studyCenterId) {
                
                $alreadyAllocateCenter = StudentStudyCenter::findByStudentId($model->id, ['studyCenterId' => $studyCenterId]);
                if (!empty($alreadyAllocateCenter)) {
                    continue;
                }

                $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId, ['status' => \common\models\caching\ModelCache::IS_ACTIVE_YES]);
                if (empty($studyCenterModel)) {
                    continue;
                }
                
                if ((count($studentStudyCenter) + $i) > 3) {
                    continue;
                }

                $data = [
                    'student_id' => $model->id,
                    'study_center_id' => $studyCenterModel['id'],
                    'perference' => count($studentStudyCenter) + $i
                ];

                if ((new StudentStudyCenter)->saveStudyCenter($data) && $data['perference'] === 1) {

                    $seatsParams = [
                        'academicYearCode' => $model->academic_year_code,
                        'streamCode' => $model->stream_code,
                        'blockCode' => $model->block_code,
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                    ];

                    $studyCenterSeatModel = StudyCenterSeat::findByStudyCenterId($studyCenterModel['id'], $seatsParams);
                    if ($studyCenterSeatModel !== NULL) {
                        $studyCenterSeatModel->preference1 = new \yii\db\Expression('preference1+1');
                        $studyCenterSeatModel->save(TRUE, ['preference1']);
                    }
                }
                $i++;
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionDeleteStudyCenter()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_DELETE_STUDY_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        // if (!Yii::$app->user->hasAdminRole() 
        //         && !Yii::$app->user->hasSubAdminRole()
        //         && !Yii::$app->user->hasMakerRole()
        //         && !Yii::$app->user->hasVerifierRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['guid']) || empty($postParams['studyCenterId'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $guid = Security::cryptoAesDecrypt($postParams['guid'], Yii::$app->params['hashKey']);
        $model = $this->__validateModelAndAccess($guid);

        $params = [
            'studyCenterId' => $postParams['studyCenterId']
        ];

        $studentStudyCenter = StudentStudyCenter::findByStudentId($model->id, $params);
        if (empty($studentStudyCenter)) {
            throw new \components\exceptions\AppException("Oops! You trying to delete student study center doesn't exist.");
        }
        
        if ($studentStudyCenter['perference'] === 1) {
            throw new \components\exceptions\AppException("You can not delete 1st preference study center.");
        }
        
        $update = FALSE;
        $total = StudentStudyCenter::findByStudentId($model->id, ['countOnly' => TRUE]);
        if ($total !== $studentStudyCenter['perference']) {
            $update = TRUE;
        }

        try {
            
            //Delete Student Study Center
            StudentStudyCenter::deleteAll('student_id =:studentId AND study_center_id =:studyCenterId', [
                ':studentId' => $model->id,
                ':studyCenterId' => $postParams['studyCenterId']
            ]);
            
            if ($update) {
                StudentStudyCenter::updateAll(['perference' => new \yii\db\Expression('perference-1')], 'student_id =:studentId AND study_center_id =:studyCenterId AND perference > :perference', [
                    ':studentId' => $model->id,
                    ':studyCenterId' => $postParams['studyCenterId'],
                    ':perference' => $studentStudyCenter['perference']
                ]);
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionPreference()
    {
        die;
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['guid']) || empty($postParams['studyCenterId']) || empty($postParams['preference'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->__validateModelAndAccess($postParams['guid']);

        $params = [
            'studyCenterId' => $postParams['studyCenterId']
        ];

        $studentStudyCenter = StudentStudyCenter::findByStudentId($model->id, $params);
        if (empty($studentStudyCenter)) {
            throw new \components\exceptions\AppException("Oops! You trying to delete student study center doesn't exist.");
        }

        if ($studentStudyCenter['perference'] == $postParams['preference']) {
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }

        //Find out Student total study Center
        $total = StudentStudyCenter::findByStudentId($model->id, ['countOnly' => TRUE]);
        if ($postParams['preference'] > $total) {
            throw new \components\exceptions\AppException("Sorry, You have assigned only $total study center(s). You can not select this preference.");
        }

        try {

            //Find StudyCenter for this Preference
            $oldStudyCenter = StudentStudyCenter::findByStudentId($model->id, ['perference' => $postParams['preference']]);
            $oldPerference = $studentStudyCenter['perference'];

            //UpdatePreference
            StudentStudyCenter::updateAll(['perference' => $postParams['preference']], 'student_id =:studentId AND study_center_id =:studyCenterId', [
                ':studentId' => $model->id,
                ':studyCenterId' => $studentStudyCenter['study_center_id']
            ]);

            StudentStudyCenter::updateAll(['perference' => $oldPerference], 'student_id =:studentId AND study_center_id =:studyCenterId', [
                ':studentId' => $model->id,
                ':studyCenterId' => $oldStudyCenter['study_center_id']
            ]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    
    public function __validateModelAndAccess($guid)
    {
       $model = $this->findByModel($guid); 
       if(!empty($model->enrollment_no)) {
          throw new \components\exceptions\AppException("Oops! You can not update study center because student already confirmed."); 
       }
       
       return $model;
    }

}
