<?php

namespace api\modules\student\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;
use common\models\StudyCenter;
use Exception;

class RegistrationController extends BaseApiController
{
    public function beforeAction($action)
    {
        $noAuthenticationActions = [
            'add-iti-student'
        ];
        if (in_array($action->id, $noAuthenticationActions)) {
            $this->roleDetails = FALSE;
            $this->basicAuthorization = false;            
        }
        if (\Yii::$app->params['applicationEnv'] != 'PROD') {
            $this->encryption = false;
        }
        return parent::beforeAction($action);
    }

    public function actionAddItiStudent()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001', 'Invalid Request Method');
        }
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $postParams = \Yii::$app->request->post();
            $postParams['date_of_birth'] = date('d-m-Y', strtotime($postParams['date_of_birth']));
            $category = trim($postParams['category']);
            if ($category == 'General') {
                $postParams['category'] = \common\models\ListType::GENERAL_CATEGORY;
            } elseif ($category == 'SC') {
                $postParams['category'] = \common\models\ListType::SC_CATEGORY;
            } elseif ($category == 'ST') {
                $postParams['category'] = \common\models\ListType::ST_CATEGORY;
            } elseif ($category == 'OBC') {
                $postParams['category'] = \common\models\ListType::OBC_CATEGORY;
            }
            if ($postParams['previous_qualification_status'] == 'pass') {
                $postParams['previous_qualification_status'] = 1;
            } elseif ($postParams['previous_qualification_status'] == 'fail') {
                $postParams['previous_qualification_status'] = 0;
            }
            $model = new \frontend\models\RegistrationForm;
            $model->form_step = 0;
            $model->academic_year = \common\models\AcademicYear::ACADEMIC_YEAR_2022;
            $model->stream_code = \common\models\Stream::STREAM_1CODE;
            $model->enrollment_no = null;
            $streamCode = \common\models\Stream::STREAM_1CODE;
            $blockCode = \common\models\Block::BLOCK_2CODE;
            if ($postParams['course_code'] == 5) {
                $streamCode = \common\models\Stream::STREAM_5CODE;
                $blockCode = \common\models\Block::STREAM_5BLOCK_1_CODE;
            }

            $academicYearCode = \common\models\AcademicYear::getActiveAcademicYearCode($streamCode);
            
            $basicParams = [
                "stream_code" => $streamCode,
                "block_code" => $blockCode,
                "regional_code" => $postParams['regional_code'] ?? null,
                // "academic_year" => \common\models\AcademicYear::ACADEMIC_YEAR_2024,
                "academic_year" => $academicYearCode,
                "course_code" => $postParams['course_code'],
                'trade_id' => (isset($postParams['trade_id']) ? $postParams['trade_id']: null),
                "existing_learner" => 0,
                "enrolment_no" => null,
                "reference_no" => null,
                "command_id" => null,
                "other_identity_name" => null,
                "is_special_category" => Student::SPECIAL_CATEGORY_ITI_ODISHA,
                "identity_type" => $postParams['identity_type'],
                "identity_no" => $postParams['identity_no'],
                "state_code" => $postParams['state_code'] ?? null,
                "email_verified" => 1,
                "mobile_verified" => 1,
                "is_api" => 1,
                // "permanent_telephone_code" => 011,
                // "correspondence_telephone_code" => 011,
            ];
            if (!isset($postParams['study_centre_code']) || !empty($postParams['study_centre_code'])) {
                $studyCentre = StudyCenter::findByCode($postParams['study_centre_code']);
                if (is_array($studyCentre) && isset($studyCentre['id'])) {
                    $basicParams['study_center_id'] = $studyCentre['id'];
                }
            }
            if (!isset($postParams['permanent_telephone_code']) ||!is_numeric($postParams['permanent_telephone_code'])) {
                $postParams['permanent_telephone_code'] = null;
            }
            if (!isset($postParams['permanent_telephone_no']) ||!is_numeric($postParams['permanent_telephone_no'])) {
                $postParams['permanent_telephone_no'] = null;
            }
            if (!isset($postParams['correspondence_telephone_code']) || !is_numeric($postParams['correspondence_telephone_code'])) {
                $postParams['correspondence_telephone_code'] = null;
            }
            if (!isset($postParams['correspondence_telephone_no']) || !is_numeric($postParams['correspondence_telephone_no'])) {
                $postParams['correspondence_telephone_no'] = null;
            }
            if (!isset($postParams['permanent_pin_code']) || !is_numeric($postParams['permanent_pin_code'])) {
                $postParams['permanent_pin_code'] = null;
            }
            if (!isset($postParams['correspondence_pin_code']) || !is_numeric($postParams['correspondence_pin_code'])) {
                $postParams['correspondence_pin_code'] = null;
            }

            $model->setBasicDetailAttributes($basicParams);
            
            if (Yii::$app->request->isPost) {
                $regFormParams = [
                    'RegistrationForm' => $postParams
                ];
                $model->load($regFormParams);
                $model->gender = $postParams['gender'];
                $previous_qualification = \components\Helper::integerToRoman($postParams['previous_qualification']);
                if ($previous_qualification) {
                    $preQualModel = \common\models\ListType::findByListType(\common\models\ListType::PREVIOUS_QUAL, [
                        'name' => $previous_qualification,
                        'resultCount' => ModelCache::RETURN_ONE
                    ]);
                    if ($preQualModel) {
                        $model->previous_qualification = $preQualModel['id'];
                    }
                }
                
                // print_r($regFormParams);die;
                if ($model->validate() && $model->validateBasicDetail()) {
                    $student = $model->postBasicDetails();
                    if (empty($student) || !is_object($student)) {
                        throw new Exception(\components\Helper::convertModelErrorsToString($model->getErrors()));
                    }
                    $transaction->commit();
                    // print_r(Yii::$app->student->identity);die;
                    return $this->successReponse(
                        $this->statusCode,
                        [
                            "nios_student_guid" => $student->guid,
                            "message" => "Student Registered Successfully"
                        ]
                    );
                } else {
                    throw new Exception(\components\Helper::convertModelErrorsToString($model->getErrors()));
                }
            }
        } catch (Exception $e) {
            $transaction->rollBack();
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }
}
