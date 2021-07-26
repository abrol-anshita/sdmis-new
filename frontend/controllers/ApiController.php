<?php

namespace frontend\controllers;

use Yii;

/**
 * Description of ApiController
 *
 * @author Nitish Mallick
 */
class ApiController extends AppController
{
    public function actionGetStudyCenter()
    {
        $params = [];
        $regionalCode = Yii::$app->request->post('regionalCenterCode');
        if (!empty($regionalCode)) {
            $params['regionalCenterCode'] = $regionalCode;
        }

        $studyCenters = \common\models\StudyCenter::getStudyCenterDropdown($params);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $studyCenters, 'prompt' => 'Select Study Center']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetSubject()
    {
        $params = [];
        $courseCode = Yii::$app->request->post('courseCode');
        $subjects = \common\models\Subject::getSubjectDropdown($courseCode, [
            'tradeIsNull' => true,
        ]);
        $template = $this->renderPartial('/registration/partials/_dropdown.php', ['dropdownArr' => $subjects, 'prompt' => 'Select Subject']);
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

        return $this->renderAjax('/registration/partials/_crop-image-modal.php', ['media' => $mediaModel]);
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
            'rotate' => $rotate,
        ];

        $newMediaModel = new \common\models\Media;
        $mediaOptions = [
            'croppingOptions' => $cropOptions,
            'oldMediaId' => $mediaModel['id'],
            'downloadPrivateFile' => true,
        ];

        $response = ['success' => 0];
        $mediaIds = $newMediaModel->processRemoteFileAndCreateNewMedia($mediaModel['cdn_path'], $mediaOptions);
        if (isset($mediaIds['orig']) && !empty($mediaIds['orig'])) {
            $response = ['success' => 1, 'image' => Yii::$app->amazons3->getPrivateMediaUrl($mediaIds['cdnPath'])];
        }

        return \components\Helper::outputJsonResponse($response);
    }

    public function actionGetPostOffice($pincode)
    {

        $config = [
            "pincode" => $pincode,
        ];
        Yii::$app->postalPincode->init($config);
        $resp = Yii::$app->postalPincode->getPostOffice();
        if (isset($resp['Status']) && $resp['Status'] != 'Success') {
            throw new \components\exceptions\AppException("Oops! Error occurred while getting post office data: " . $resp['Message']);
        }
        // echo '<pre>';
        // print_r($resp);
        Yii::$app->session->set('postOfficeDetails', $resp['PostOffice']);
        // echo '<pre>'; print_r(Yii::$app->session->get('postOfficeData')); die;
        $template = $this->renderAjax('/api/_post-office-modal.php', ['postOfficeDetails' => $resp['PostOffice']]);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

}
