<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\common;

use common\models\location\District;
use components\Security;
use Yii;

/**
 * Description of ApiController
 *
 * @author Pawan Kumar
 */
class ApiController extends \backend\controllers\AdminController
{
   public function actionGetStudyCenter()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $params = [];
        $encregionalCode = Yii::$app->request->post('regionalCenterCode');
        $encmediumCode = Yii::$app->request->post('mediumCode');
        $encsubjectCode = Yii::$app->request->post('subjectCode');

        $regionalCode = Security::cryptoAesDecrypt($encregionalCode, Yii::$app->params['hashKey']);
        $mediumCode = Security::cryptoAesDecrypt($encmediumCode, Yii::$app->params['hashKey']);
        $subjectCode = Security::cryptoAesDecrypt($encsubjectCode, Yii::$app->params['hashKey']);
        

        $sendByCode = false;
        if (!empty($mediumCode) && !empty($subjectCode)) {
            $params = [
                'mediumCode' => $mediumCode,
                'subjectCode' => $subjectCode,
                'joinWithSubjectExpert' => 'innerJoin',
                'joinWithSubjectExpertDetail' => 'innerJoin',
                'joinWithSubject' => 'innerJoin',
                'joinWithMedium' => 'innerJoin'
            ];
            //$sendByCode = true;
        }

        if (!empty($regionalCode)) {
            $params['regionalCenterCode'] = $regionalCode;
        }

        $studyCenters = \common\models\StudyCenter::getStudyCenterDropdown($params, $sendByCode);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $studyCenters, 'prompt' => 'Select Study Center']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionGetSubject()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $params = [];
        $enccourseCode = Yii::$app->request->post('courseCode');
        $courseCode = Security::cryptoAesDecrypt($enccourseCode, Yii::$app->params['hashKey']);
        $subjects = \common\models\Subject::getSubjectDropdown($courseCode);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $subjects, 'prompt' => 'Select Subject']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetRegional()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $params = [];
        $encstate = Yii::$app->request->post('statecode');
        $state = Security::cryptoAesDecrypt($encstate, Yii::$app->params['hashKey']);
        $regionalList = \common\models\Regional::getRegionalCenterDropdown(['stateCode' => $state]);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $regionalList, 'prompt' => 'Select Regional Centre']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetDistrictByRegional()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $params = [];
        $encregional = Yii::$app->request->post('regional');
        $regional = Security::cryptoAesDecrypt($encregional, Yii::$app->params['hashKey']);
        $district = District::getDistrictDropdown(['regionalCentreCode' => $regional]);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $district, 'prompt' => 'Select District']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionCropMediaModal($mediaId, $studentGuid)
    {
        if (empty($mediaId) || empty($studentGuid)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $studentModel = \common\models\Student::findByGuid($studentGuid);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $studentDocuments = \common\models\StudentDocument::findByStudentId($studentModel['id'], ['mediaId' => $mediaId]);
        if (empty($studentDocuments)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }
        
        $mediaModel = \common\models\Media::findById($mediaId);
        if ($mediaModel == null) {
            throw new \components\exceptions\AppException("Oops! You trying to access media doesn't exist or deleted.");
        }

        return $this->renderAjax('/common/student/partials/_crop-image-modal.php', ['media' => $mediaModel]);
    }

    public function actionCropMedia()
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams['mediaId'])) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $mediaModel = \common\models\Media::findById($postParams['mediaId']);
        if ($mediaModel == null) {
            throw new \components\exceptions\AppException("Oops! You trying to access media doesn't exist or deleted.");
        }

        $x = (int) round((float) $postParams['x'], 0, PHP_ROUND_HALF_DOWN);
        $y = (int) round((float) $postParams['y'], 0, PHP_ROUND_HALF_DOWN);
        $width = (int) round((float) $postParams['width'], 0, PHP_ROUND_HALF_UP);
        $height = (int) round((float) $postParams['height'], 0, PHP_ROUND_HALF_UP);
        $rotate = (int) $postParams['rotate'];
        
        $x = $x < 0 ? 0 : $x;
        $y = $y < 0 ? 0 : $y;

        $cropOptions = [
            'width' => $width,
            'height' => $height,
            'x' => $x,
            'y' => $y,
            'rotate' => $rotate
        ];

        $newMediaModel = new \common\models\Media;
        $mediaOptions = [
            'croppingOptions' => $cropOptions,
            'oldMediaId' => $mediaModel['id'],
            'downloadPrivateFile' => true
        ];

        $response = ['success' => 0];
        $mediaIds = $newMediaModel->processRemoteFileAndCreateNewMedia($mediaModel['cdn_path'], $mediaOptions);
        if (isset($mediaIds['orig']) && !empty($mediaIds['orig'])) {
            $response = ['success' => 1, 'image' => Yii::$app->amazons3->getPrivateMediaUrl($mediaIds['cdnPath'])];
        }

        return \components\Helper::outputJsonResponse($response);
    }

}
