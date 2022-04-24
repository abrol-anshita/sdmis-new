<?php

namespace api\modules\student\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;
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
            $basicParams = [
                "stream_code" => \common\models\Stream::STREAM_1CODE,
                "block_code" => \common\models\Block::BLOCK_1CODE,
                "regional_code" => $postParams['regional_code'] ?? null,
                "academic_year" => \common\models\AcademicYear::ACADEMIC_YEAR_2022,
                "course_code" => $postParams['course_code'],
                "existing_learner" => 0,
                "enrolment_no" => null,
                "reference_no" => null,
                "command_id" => null,
                "other_identity_name" => null,
                "is_special_category" => Student::SPECIAL_CATEGORY_ITI,
                "identity_type" => $postParams['identity_type'],
                "identity_no" => $postParams['identity_no'],
                "state_code" => $postParams['state_code'] ?? null,
                "email_verified" => 1,
                "mobile_verified" => 1
            ];
            $model->setBasicDetailAttributes($basicParams);
            if (Yii::$app->request->isPost) {
                $regFormParams = [
                    'RegistrationForm' => $postParams
                ];
                $model->load($regFormParams);
                $model->gender = $postParams['gender'];
                
                // print_r($regFormParams);die;
                if ($model->validate() && $model->validateBasicDetail() && $model->postBasicDetails()) {
                    $transaction->commit();
                    return $this->successReponse(
                        $this->statusCode,
                        [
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
