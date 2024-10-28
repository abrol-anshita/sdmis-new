<?php

namespace api\modules\result\controllers\v2;

use common\models\Block;
use Yii;
use common\models\caching\ModelCache;
use common\models\Course;
use common\models\ExistingStudent;
use common\models\ListType;
use common\models\Student;
use common\models\StudentDocument;
use common\models\StudentExamSubject;
use common\models\StudentSubjectRecheck;
use result\models\ResultSubject;
use common\models\Subject;
use components\Helper;
use components\Security;
use result\models\SearchModel;
use result\models\SecondaryResult;
use result\models\RecheckResultNotify;
use result\models\PenaltyType;
use result\models\PublicExamResult;
use result\models\UnfairMeans;
use Exception;
use result\models\LogPlaResultApi;
use result\models\MarksheetSearchModel;
use result\models\Result;

class StudentController extends \api\modules\result\controllers\StudentController
{
    private $actionParamsAllowed = [
        'certificate' => ['type','rollNo', 'mobileNo', 'year', 'month'],
        'search' => ['rollNo', 'type'],
        'ufmCertificate' => ['rollNo'],
        'UllasResult' => ['data'],
        'getRecheckRevalSubjects' => ["rollNo", "courseCode", "examYear", "examBlock", "examType"],
    ];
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

    public function actionList()
    {
        try {
            $postParams = Yii::$app->request->post();

            if (empty($postParams['year'])) {
                throw new \yii\web\HttpException(500, 'Year can not be blank.');
            }

            if (!isset($postParams['page']) || empty($postParams['page'])) {
                throw new \yii\web\HttpException(500, 'Page number can not be blank.');
            }

            if (!isset($postParams['pageLimit']) || empty($postParams['pageLimit'])) {
                throw new \yii\web\HttpException(500, 'Page Limit can not be blank.');
            }

            if (empty($postParams['month'])) {
                throw new \yii\web\HttpException(500, 'Month can not be blank.');
            }

            if (empty($postParams['state'])) {
                throw new \yii\web\HttpException(500, 'State can not be blank.');
            }

            if (empty($postParams['district'])) {
                throw new \yii\web\HttpException(500, 'District can not be blank.');
            }

            $model = new MarksheetSearchModel();
            $model->program_id = $postParams['programId'];
            // echo base64_decode('Mg==');
            $params = ['MarksheetSearchModel' => [
                // 'state' => $postParams['state'],
                // 'distname' => $postParams['district'],
                'state_code' => $postParams['state'],
                'district_code' => $postParams['district'],
                'exam_year' => (int) $postParams['year'],
                'exam_month' => (int) $postParams['month'],
                // 'exam_month' => MarksheetSearchModel::getMonthCode($postParams['month']),
                // 'exam_month' => 10,
                // 'program_id' => 2
            ]];

            //     "serialNo”: "421002633",
            // "rollNo": "21269001010001",
            // "name": "JEMA MAJHI",
            // "motherName": "NA",
            // "fatherName": "KARMA MAJHI",
            // "age": "49",
            // "date": "24/01/2024",
            // "marksReading": "33",
            // "marksWriting": "28",
            // "marksNumeracy": "40",
            // "total": "101",
            // "result": "उत्तीर्ण / Pass"

            $model->scenario = MarksheetSearchModel::SCENARIO_RESULT_API;
            $model->load($params);
            $list = [];
            // var_dump($a);
            $totalCount = 0;
            if ($model->load($params) && $model->validate()) {
                $model->load($postParams);
                // print_r($postParams);die;
                if ($postParams['programId'] == MarksheetSearchModel::BLP_PROGRAME_ID) {
                    $postParams['selectCols'] = ['count(*) as totalCount'];
                    $postParams['resultCount'] = \common\models\caching\ModelCache::RETURN_ONE;
                    $resp = $model->getDataWithPagination($postParams);
                    if ($resp['totalCount'] == 0) {
                        throw new \yii\web\HttpException(400, 'No Records Found');
                    } 
                    $totalCount = $resp['totalCount'];
                    $postParams['selectCols'] = [
                        'result_pla.mhtno as serialNo',
                        'result_pla.roll as rollNo',
                        'result_pla.name',
                        'result_pla.mname as motherName',
                        'result_pla.fname as fatherName',
                        'result_pla.age',
                        'result_pla.date_dec as date',
                        'result_pla.mrk_read as marksReading',
                        'result_pla.mrk_write as marksWriting',
                        'result_pla.mrk_numer as marksNumeracy',
                        'result_pla.mrk_total as total',
                        'result_pla.result as result',
                        'result_pla.exam_year',
                        'result_pla.exam_month',
                        'result_pla.program_id',
                    ];
                    $postParams['resultCount'] = \common\models\caching\ModelCache::RETURN_ALL;
                    $postParams['limit'] = $postParams['pageLimit'] ?? 10;
                    $postParams['offset'] = ($postParams['page']-1)*$postParams['pageLimit'] ?? 0;
                    $list = $model->getDataWithPagination($postParams);
                    foreach($list as $k=>$val) {
                        $date = str_replace('/', '-', $val['date']);
                        $ts = strtotime($date);
                        $list[$k]['date'] = date('d-m-Y', $ts);
                    }

                } elseif ($postParams['programId'] == MarksheetSearchModel::NILP_PROGRAME_ID) {
                    $postParams['selectCols'] = ['count(*) as totalCount'];
                    $postParams['resultCount'] = \common\models\caching\ModelCache::RETURN_ONE;
                    $resp = $model->getDataWithPaginationUllas($postParams);
                    if ($resp['totalCount'] == 0) {
                        throw new \yii\web\HttpException(400, 'No Records Found');
                    } 
                    $totalCount = $resp['totalCount'];
                    $postParams['selectCols'] = [
                        'log_pla_result_api.mhtno as serialNo',
                        'log_pla_result_api.enrollment_no as rollNo',
                        "concat(log_pla_result_api.first_name, ' ', log_pla_result_api.last_name) as name",
                        'log_pla_result_api.mother_name as motherName',
                        'log_pla_result_api.father_name as fatherName',
                        'log_pla_result_api.age',
                        'log_pla_result_api.result_date as date',
                        'log_pla_result_api.reading as marksReading',
                        'log_pla_result_api.writing as marksWriting',
                        'log_pla_result_api.numeracy as marksNumeracy',
                        'log_pla_result_api.total_marks as total',
                        'log_pla_result_api.marks_status as result',
                        'log_pla_result_api.exam_year',
                        'log_pla_result_api.exam_month',
                        // $postParams['programId'] . ' as program_id'
                    ];
                    $postParams['resultCount'] = \common\models\caching\ModelCache::RETURN_ALL;
                    $postParams['limit'] = $postParams['pageLimit'] ?? 10;
                    $postParams['offset'] = ($postParams['page']-1)*$postParams['pageLimit'] ?? 0;
                    $list = $model->getDataWithPaginationUllas($postParams);
                    foreach($list as $k=>$val) {
                        $list[$k]['program_id'] = $postParams['programId'];
                        $date = str_replace('/', '-', $val['date']);
                        $ts = strtotime($date);
                        $list[$k]['date'] = date('d-m-Y', $ts);
                    }
                }
                
                // print_r($list);die;
                if (empty($list)) {
                    throw new \yii\web\HttpException(400, 'No Records Found');
                }
            }

            return $this->successResponse(
                $this->statusCode,
                [
                    'list' => $list,
                    'pageLimit' => $postParams['pageLimit'] ?? 10,
                    'nextPage' => $postParams['page'] + 1,
                    'totalCount' => $totalCount,
                    "message" => "Results found successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }

    public function actionCertificate()
    {
        try {
            $model = new \result\models\MarksheetSearchModel;
            $postParams = Yii::$app->request->post();
            //print_r($postParams['rollNo']);die;
            if (!isset($postParams['type']) || empty($postParams['type']) || !in_array($postParams['type'], [1,2])) {
                return $this->failedResponse('ERR001', 'Type can not be blank.');
            }
            if ($postParams['type'] == 1 && (!isset($postParams['rollNo']) || empty($postParams['rollNo']))) {
                return $this->failedResponse('ERR001', 'Roll number can not be blank.');
            } elseif ($postParams['type'] == 2 && (!isset($postParams['mobileNo']) || empty($postParams['mobileNo']))) {
                return $this->failedResponse('ERR001', 'Mobile no can not be blank.');
            }

            if (empty($postParams['year']) || empty($postParams['year'])) {
                return $this->failedResponse('ERR002', 'Exam year can not be blank.');
            }
            if (!isset($postParams['month']) || empty($postParams['month'])) {
                return $this->failedResponse('ERR003', 'Exam month can not be blank.');
            }
            $params = ['MarksheetSearchModel' => [
                'roll_number' => isset($postParams['rollNo']) ? $postParams['rollNo'] :  '',
                'mobile_no' => isset($postParams['mobileNo']) ? $postParams['mobileNo'] : '',
                'exam_year' => (int) $postParams['year'],
                'exam_month' => $postParams['month'],
                // 'exam_month' => MarksheetSearchModel::getMonthCode($postParams['month']),
                // 'exam_month' => 10,
                'program_id' => $postParams['programId']
            ]];
            $fileName = 'result-';
            $model->scenario = MarksheetSearchModel::SCENARIO_RESULT_API;
            // $model->load($params);
            $htmlData = '';
            // $model->program_id = base64_decode($params['program_id']);
            // if (Yii::$app->request->isPost) {
            if ($model->load($params) && $model->validate()) {
                if ($postParams['programId'] == MarksheetSearchModel::NILP_PROGRAME_ID) {
                    $studentDataModel = $model->getDataV2();
                    // print_r($studentDataModel);die;

                    if (empty($studentDataModel)) {
                        return $this->failedResponse('ERR004', 'NO RECORD FOUND');
                        //throw new \yii\web\HttpException(400, 'No Records Found');
                    } else {
                        $htmlData = $this->renderPartial('@result/views/home/nios-certificate-ullas-2', ['studentDataModel' => $studentDataModel]);
                        $fileName .= $studentDataModel->enrollment_no;
                    }
                } elseif ($postParams['programId'] == MarksheetSearchModel::BLP_PROGRAME_ID) {
                    $studentDataModel = $model->getData();
                    // print_r($studentDataModel);die;

                    if (empty($studentDataModel)) {
                        return $this->failedResponse('ERR004', 'NO RECORD FOUND');
                        //throw new \yii\web\HttpException(400, 'No Records Found');
                    } else {
                        $htmlData = $this->renderPartial('@result/views/home/nios-certificate-blp-2', ['studentDataModel' => $studentDataModel]);
                        $fileName .= $studentDataModel->roll;
                    }
                }
            }

            // echo $htmlData;die;
            $mpdf = new \Mpdf\Mpdf([ 'tempDir' => '/tmp' ]); //['default_font' => 'DejaVuSans']
            // $mpdf->tempDir = '/tmp';
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->use_kwt = true;
            $mpdf->shrink_tables_to_fit = 1;

            $mpdf->WriteHTML($htmlData);
            $fileName .= ".pdf"; 
            $mpdf->Output($fileName, 'D');
            exit;

            // return $this->successResponse(
            //     $this->statusCode,
            //     [
            //         'htmlData' => $htmlData,
            //         "message" => "Certificate found successfully"
            //     ]
            // );
        } catch (Exception $e) {
            // echo $e->getMessage();die;
            return $this->failedResponse('ERR005', $e->getMessage());
        }
    }

    public function actionCertificatePublicOnDemand()
    {
        try {
            $postParams = Yii::$app->request->post();
            //print_r($postParams['rollNo']);die;
            if (!isset($postParams['rollNo']) || empty($postParams['year']) || empty($postParams['month'])) {
                throw new \yii\web\HttpException(500, 'Roll number can not be blank.');
            }
            // print_r($postParams); die;
            // $type = $postParams['SearchModel']['type'];
            $type = 2;
            $penaltyType = [];
            $recheckNotification = [];
            if ($type == SearchModel::TYPE_ONDEMAND) {
                $resultModel = SecondaryResult::find()->where('OLROLL=:rollNo', [':rollNo' => $postParams['rollNo']])->one();
                $recheckNotificationModels = RecheckResultNotify::find()->where('olroll=:rollNo', [':rollNo' => $postParams['rollNo']])->asArray()->all();
                if (!empty($recheckNotificationModels)) {
                    $recheckNotification = \yii\helpers\ArrayHelper::map($recheckNotificationModels, 'olsub1', 'res1');
                }
                if (!empty($resultModel)) {
                    $penaltyType = PenaltyType::find()->where('code=:code', [':code' => $resultModel['PTAG']])->one();
                }
            }
            if ($type == SearchModel::TYPE_PUBLIC_EXAM) {
                //commented for time being
                // if ($type == SearchModel::TYPE_PUBLIC_EXAM || $type == SearchModel::TYPE_RW_LETTER) {
                $resultModel = PublicExamResult::find()->where('OLROLL=:rollNo AND year=:year', [':rollNo' => $postParams['rollNo'], ':year' => $postParams['year']])->one();
                if (!empty($resultModel)) {
                    $penaltyType = PenaltyType::find()->where('code=:code', [':code' => $resultModel['PTAG']])->one();
                }
            }
            // if ($resultModel !== NULL) {
            if ($type == SearchModel::TYPE_RW_LETTER) {
                $unfairMeansModel = UnfairMeans::find()->where('rollno_n=:rollNo', [':rollNo' => $postParams['rollNo']])->one();
                if (empty($unfairMeansModel)) {
                    throw new \yii\web\HttpException(400, 'Sorry, No unfair means record found with Roll Number: ' . $postParams['rollNo']);
                }
                return $this->render('_rw-letter', [
                    //'result' => $resultModel,
                    'type' => $type,
                    'unfairMeansModel' => $unfairMeansModel
                ]);
            }
            $htmlData = $this->renderPartial('@result/views/home/result_new', [
                'result' => $resultModel,
                'type' => $type,
                'penaltyType' => $penaltyType,
                'recheckNotification' => $recheckNotification,
            ]);

            return $this->successResponse(
                $this->statusCode,
                [
                    'htmlData' => $htmlData,
                    "message" => "Certificate found successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }

    public function actionPlaResult()
    {
        try {
            $model = new \result\models\MarksheetSearchModel;
            $postParams = Yii::$app->request->post();
            //print_r($postParams['rollNo']);die;
            if (!isset($postParams['rollNo']) || empty($postParams['year']) || empty($postParams['month'])) {
                throw new \yii\web\HttpException(500, 'Roll number can not be blank.');
            }
            $params = ['MarksheetSearchModel' => [
                'roll_number' => $postParams['rollNo'],
                'exam_year' => (int) $postParams['year'],
                'exam_month' => MarksheetSearchModel::getMonthCode($postParams['month']),
                // 'exam_month' => 10,
                // 'program_id' => 2
            ]];
            $model->scenario = MarksheetSearchModel::SCENARIO_RESULT_API;
            // $model->load($params);
            $htmlData = '';
            // $model->program_id = base64_decode($params['program_id']);
            // if (Yii::$app->request->isPost) {
            if ($model->load($params) && $model->validate()) {
                $studentDataModel = $model->getData();
                // print_r($studentDataModel);die;

                if (empty($studentDataModel)) {
                    return $this->failedResponse('ERR003', 'NO RECORD FOUND');
                    //throw new \yii\web\HttpException(400, 'No Records Found');
                } else {
                    $htmlData = $this->renderPartial('@result/views/home/nios-certificate', ['studentDataModel' => $studentDataModel]);
                }
            }
            // }

            return $this->successResponse(
                $this->statusCode,
                [
                    'htmlData' => $htmlData,
                    "message" => "Certificate found successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }

    public function actionSearch()
    {
        try {
            $postParams = Yii::$app->request->post();
            // check if extra params
            if (!isset($postParams['rollNo']) || empty($postParams['rollNo'])) {
                return $this->failedResponse('ERR001', 'Roll number can not be blank.');
            }
            if (!isset($postParams['type']) || empty($postParams['type']) || !is_numeric($postParams['type'])) {
                return $this->failedResponse('ERR002', 'Result type can not be blank.');
            }
            $diff = array_diff(array_keys($postParams), $this->actionParamsAllowed['search']);
            // print_r($diff);die;
            if (count($diff) > 0) {
                return $this->failedResponse('ERR003', 'Extra params not allowed: ' . implode(',', array_values($diff)));
            }
            
            $type = $postParams['type'];
            
            $result_type = '';
            $courseCode = [];
            if ($type == 3) {
                $result_type = 'obe';
                $type = 2;
                $courseCode = [Course::OBE_LEVEL_A, Course::OBE_LEVEL_B, Course::OBE_LEVEL_C];
            }
            $penaltyType = [];
            $recheckNotification = [];
            $resultModel = \result\models\Result::find()->where('result.enrollment_no=:rollNo AND result.type=:type', [':rollNo' => $postParams['rollNo'], ':type' => $type]);
            if ($result_type == 'obe') {
                $resultModel->andWhere(['IN', 'result.course_code', $courseCode]);
            }
            $resultModel = $resultModel->select(['result.*'])->asArray()->one();
            // print_r($resultModel);die;

            $photo = '';
            $studentModel = Student::findByEnrollment($postParams['rollNo']);
            
            if (!empty($studentModel)) {
                $photo = StudentDocument::getStudentPhotoForAttendance($studentModel['id'], [
                    'type' => StudentDocument::PHOTO
                ]);
            }
            
            if (empty($resultModel)) {
                return $this->failedResponse('ERR004', 'No Result Found');
            }

            $resultSubjectModels = \result\models\ResultSubject::find()->where('result_id=:resultId', [':resultId' => $resultModel['id']])->all();

            // $result_type = '';
            // if (!in_array($resultModel['course_code'], [Course::SECONDARY,Course::SENIOR_SECONDARY])) {
            //     $result_type = 'obe';
            // } elseif ($resultModel['type'] == Result::RESULT_TYPE_PUBLIC) {
            //     $result_type = 'public';
            // } elseif ($resultModel['type'] == Result::RESULT_TYPE_ONDEMAND) {
            //     $result_type = 'ondemand';
            // }
            // print_r(ListType::findById($resultModel['final_result']));

            $resp = [
                "enrollment_number" => $resultModel['enrollment_no'],
                // "result_type" => $result_type,
                "course" => Course::getNameByCode($resultModel['course_code']),
                "result_date" =>(!empty($resultModel['result_date'])) ? date('d-m-Y',strtotime($resultModel['result_date'])) : null,
                "print_date" => date('d-m-Y'),
                "candidate_name" => $resultModel['student_name'],
                "dob" => date('d-m-Y',strtotime($resultModel['date_of_birth'])),//"1990-06-27",
                "father_name" => $resultModel['father_name'],
                "mother_name" => $resultModel['mother_name'],
                "examination_year" => $resultModel['exam_year'],//"April - 2024",
                "examination_month" => $resultModel['exam_month'],
                // "final_result" => Result::getFinalResult($resultModel['final_result']),
                "final_result" => ListType::getListTypeName($resultModel['final_result']),
                'photo' => $photo
            ];

            foreach($resultSubjectModels as $key=>$resultSubjectModel) {
                $subjectName = Subject::getName($resultSubjectModel->subject_code);
                if (!in_array($resultModel['course_code'], [Course::SECONDARY,Course::SENIOR_SECONDARY]) && !empty($resultSubjectModel->description)) {
                    $subjectName .= ' ('. $resultSubjectModel->description . ')';
                }
                $resp['result_data'][$key] = [
                    // "id" => $resultSubjectModel->id,
                    "subject_code" => $resultSubjectModel->subject_code,
                    "subject_name" => $subjectName,
                    "theory" => $resultSubjectModel->theory_marks,
                    "practical" => $resultSubjectModel->practical_marks,
                    "internal" => $resultSubjectModel->tma_marks,
                    "total" => $resultSubjectModel->total_marks,
                    "result" => ListType::getListTypeName($resultSubjectModel->is_result)
                ];
            }

            $resp['qrcode'] = Yii::$app->params['domain'] . '/search/qrcode?params=' . urlencode($this->_generateQrCodeParams($resp));

            return $this->successResponse(
                $this->statusCode,
                [
                    'result' => $resp,
                    "message" => "Result found successfully"
                ]
            );
        } catch(Exception $e) {
            return $this->failedResponse('ERR005', $e->getMessage());
        }
        
    }

    private function _generateQrCodeParams($resp) 
    {
        $params = [];
        // $course = \app\models\SearchModel::getCourseName($result->OLROLL);
        $totalMarks = 0;
        if (!empty($result['exam_year'])) {
            $params ['ExamYear'] = $resp['examination_year'];
        }
        if (!empty($resp['enrollment_number'])) {
            $params ['EnrollmentNo'] = $resp['enrollment_number'];
        }
        if (!empty($resp['candidate_name'])) {
            $params ['Name'] = $resp['candidate_name'];
        }
        if (!empty($resp['mother_name'])) {
            $params ['MotherName'] = $resp['mother_name'];
        }
        if (!empty($resp['father_name'])) {
            $params ['FatherName'] = $resp['father_name'];
        }
        $totalMarks = 0;
        if (isset($resp['result_data']) && !empty($resp['result_data'])) {
            foreach($resp['result_data'] as $rk=>$resultSubject) {
                if(is_numeric($resultSubject['total'])){
                    $totalMarks += $resultSubject['total'];
                }
                $params['sub'.($rk+1)] = $resultSubject['subject_code']."-".$resultSubject['total']."-".$resultSubject['result'];
            }
            $params['totalMarks'] = 'Total-'.$totalMarks;
        }

        if (isset($resp['subjects']) && !empty($resp['subjects'])) {
            foreach($resp['subjects'] as $rk=>$resultSubject) {
                $total = (isset($resultSubject['total'])) ? $resultSubject['total'] : '';
                $params['sub'.($rk+1)] = $resultSubject['subject_code']."-".$total."-".$resultSubject['recheck_result'];
            }
            $params['totalMarks'] = 'Total-'.$totalMarks;
        }
        
        if (!empty($resp['final_result']))
            $params['result'] = $resp['final_result'];

        return Security::encrypt(Yii::$app->params['hashKey'],  serialize($params));
    }

    public function actionUfmCertificate()
    {
        $postParams = Yii::$app->request->post();
        // check if extra params
        if (!isset($postParams['rollNo']) || empty($postParams['rollNo'])) {
            return $this->failedResponse('ERR001', 'Roll number can not be blank.');
        }
        $diff = array_diff(array_keys($postParams), $this->actionParamsAllowed['ufmCertificate']);
        // print_r($diff);die;
        if (count($diff) > 0) {
            return $this->failedResponse('ERR002', 'Extra params not allowed: ' . implode(',', array_values($diff)));
        }
        try {
            $unfairMeansModel = Result::find()->where('enrollment_no=:rollNo AND unfair_letter_date is not null and unfair_meeting_date is not null', [':rollNo' => $postParams['rollNo']])->one();
            if (empty($unfairMeansModel)) {
                return $this->failedResponse('ERR003', 'Sorry, No unfair means record found with Roll Number: ' . $postParams['rollNo']);
            }

            $unfairMeansSubjectModels = ResultSubject::find()->where('result_id=:resultId AND unfair_tag is not null', [':resultId' => $unfairMeansModel->id])->all();
            // print_r($unfairMeansSubjectModels);die;
            if (empty($unfairMeansModel)) {
                return $this->failedResponse('ERR004', 'Sorry, No unfair means record found with Roll Number: ' . $postParams['rollNo']);
            }

            $htmlData = $this->renderPartial('@result/views/home/_rw-letter', ['unfairMeansModel' => $unfairMeansModel, 'unfairMeansSubjectModels' => $unfairMeansSubjectModels]);

           
            return $this->successResponse(
                $this->statusCode,
                [
                    'htmlData' => $htmlData,
                    "message" => "UFM Certificate Details"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR005', $e->getMessage());
        }
    }

    public function actionUllasResult()
    {
        $postParams = Yii::$app->request->post();
        // check if extra params
        if (!isset($postParams['data']) || !is_array($postParams['data']) || empty($postParams['data'])) {
            return $this->failedResponse('ERR001', 'Data can not be blank.');
        }
        $diff = array_diff(array_keys($postParams), $this->actionParamsAllowed['UllasResult']);
        // print_r($diff);die;
        if (count($diff) > 0) {
            return $this->failedResponse('ERR002', 'Extra params not allowed: ' . implode(',', array_values($diff)));
        }
        try {
            $data = $postParams['data'];
            $respData = [];
            foreach($data as $idx=>$row) {
                $rowResp = [
                    'nic_result_id' => $row['nic_result_id'],
                    'nios_reference_id' => '',
                    'error' => ''
                ];

                $logPlaResultApiLog = LogPlaResultApi::findByNicResultId($row['nic_result_id'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'orderBy' => ['id' => SORT_DESC]
                ]);

                if (empty($logPlaResultApiLog)) {
                    $logPlaResultApiLog = new LogPlaResultApi();
                }

                $logPlaResultApiLog->attributes = $row;
                $logPlaResultApiLog->nic_result_id = (string) $row['nic_result_id'];
                $logPlaResultApiLog->exam_id = (string) $row['exam_id'];
                if ($logPlaResultApiLog->save()) {
                    $rowResp['nios_reference_id'] = $logPlaResultApiLog->id;
                } else {
                    $rowResp['error'] = Helper::convertModelErrorsToString($logPlaResultApiLog->errors); 
                }

                $respData[] = $rowResp;
            }
            return $this->successResponse(
                $this->statusCode,
                [
                    'data' => $respData,
                    "message" => "Records updated successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR003', $e->getMessage());
        }
    }

    public function actionFindEnrollmentNo()
    {
        try {
            $postParams = Yii::$app->request->post();

            if (!isset($postParams['type']) || empty($postParams['type']) || !in_array($postParams['type'], [1])) {
                return $this->failedResponse('ERR001', 'Type can not be blank.');
            }
            if ($postParams['type'] == 1 && (!isset($postParams['mobileNo']) || empty($postParams['mobileNo']))) {
                return $this->failedResponse('ERR002', 'Mobile number can not be blank.');
            }

            if (!isset($postParams['programId']) || empty($postParams['programId']) || !in_array($postParams['type'], [1,2])) {
                return $this->failedResponse('ERR003', 'Program ID can not be blank.');
            }

            $model = new MarksheetSearchModel();
            $model->program_id = $postParams['programId'];
            // echo base64_decode('Mg==');
            $params = ['MarksheetSearchModel' => [
                'program_id' => $postParams['programId']
            ]];

            $model->scenario = MarksheetSearchModel::SCENARIO_RESULT_API;
            $model->load($params);
            $list = [];
            if ($postParams['programId'] == MarksheetSearchModel::NILP_PROGRAME_ID) {
                $params['selectCols'] = [
                    'log_pla_result_api.enrollment_no as enrollmentNo',
                    "concat(log_pla_result_api.first_name, ' ', log_pla_result_api.last_name) as name",
                    'log_pla_result_api.mother_name as motherName',
                    'log_pla_result_api.father_name as fatherName',
                ];
                $params['resultCount'] = \common\models\caching\ModelCache::RETURN_ALL;
                $params['limit'] = $postParams['pageLimit'] ?? 10;
                $params['offset'] = $postParams['page'] ?? 0;
                $list = LogPlaResultApi::findByMobileNo($postParams['mobileNo'], $params);
            }
            // print_r($list);die;
            if (empty($list)) {
                throw new \yii\web\HttpException(400, 'No Records Found');
            }

            return $this->successResponse(
                $this->statusCode,
                [
                    'list' => $list,
                    // 'pageLimit' => $postParams['pageLimit'] ?? 10,
                    // 'nextPage' => $postParams['page'] + 1,
                    "message" => "Enrollment No found successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }

    public function actionGetRecheckRevalSubjects()
    {
        try {
            $postParams = Yii::$app->request->post();
            // check if extra params
            if (!isset($postParams['rollNo']) || empty($postParams['rollNo'])) {
                return $this->failedResponse('ERR001', 'Roll number can not be blank.');
            }
            if (!isset($postParams['examYear']) || empty($postParams['examYear'])) {
                return $this->failedResponse('ERR002', 'Exam Year can not be blank.');
            }
            if (!isset($postParams['examBlock']) || empty($postParams['examBlock'])) {
                return $this->failedResponse('ERR003', 'Exam Block can not be blank.');
            }
            if (!isset($postParams['courseCode']) || empty($postParams['courseCode'])) {
                return $this->failedResponse('ERR003', 'Course Code can not be blank.');
            }
            if (!isset($postParams['examType']) || empty($postParams['examType']) || !is_numeric($postParams['examType'])) {
                return $this->failedResponse('ERR004', 'Exam type can not be blank.');
            }
            $diff = array_diff(array_keys($postParams), $this->actionParamsAllowed['getRecheckRevalSubjects']);
            // print_r($diff);die;
            if (count($diff) > 0) {
                return $this->failedResponse('ERR005', 'Extra params not allowed: ' . implode(',', array_values($diff)));
            }
            
            $examType = $postParams['examType'];
            $penaltyType = [];
            $recheckNotification = [];

            $studentModel = Student::findByEnrollment($postParams['rollNo'], ['courseCode' => $postParams['courseCode']]);
            if (empty($studentModel) || empty($studentModel['id'])) {
                return $this->failedResponse('ERR006', 'No Student Found with this roll no');
            }

            $photo = '';
            $studentModel = Student::findByEnrollment($postParams['rollNo']);
            
            if (!empty($studentModel)) {
                $photo = StudentDocument::getStudentPhotoForAttendance($studentModel['id'], [
                    'type' => StudentDocument::PHOTO
                ]);
            }

            $recheckRevalSujects = StudentSubjectRecheck::find()->where('student_subject_recheck.student_id=:studentId AND student_subject_recheck.exam_type=:examType AND student_subject_recheck.exam_year=:examYear AND student_subject_recheck.exam_block=:examBlock', [':studentId' => $studentModel['id'], ':examType' => $examType, ':examYear' => $postParams['examYear'], ':examBlock' => $postParams['examBlock']])->asArray()->all();
            // print_r($recheckRevalSujects);die;

            if (empty($recheckRevalSujects)) {
                return $this->failedResponse('ERR007', 'No Recheck Reval Record Found');
            }


            $resp = [
                "enrollment_number" => $studentModel['enrollment_no'],
                "course" => Course::getNameByCode($studentModel['course_code']),
                // "result_date" => $resultModel['result_date'],
                "candidate_name" => $studentModel['name'],
                "dob" => $studentModel['date_of_birth'],//"1990-06-27",
                "father_name" => $studentModel['father_name'],
                "mother_name" => $studentModel['mother_name'],
                "print_date" => date('d-m-Y'),
                "photo" => $photo,
                // "examination_year" => $resultModel['exam_year'],//"April - 2024",
                // "examination_month" => $resultModel['exam_month']
            ];

            foreach($recheckRevalSujects as $key=>$recheckRevalSuject) {
                $subjectName = Subject::getName($recheckRevalSuject['subject_code']);
                $resp['subjects'][$key] = [
                    // "id" => $resultSubjectModel->id,
                    "subject_code" => $recheckRevalSuject['subject_code'],
                    "subject_name" => $subjectName,
                    "exam_date" => $recheckRevalSuject['exam_date'],
                    "applied_date" => $recheckRevalSuject['applied_date'],
                    "recheck_result" => $recheckRevalSuject['recheck_result']
                ];
            }

            $resp['qrcode'] = Yii::$app->params['domain'] . '/search/qrcode?params=' . urlencode($this->_generateQrCodeParams($resp));

            return $this->successResponse(
                $this->statusCode,
                [
                    'result' => $resp,
                    "message" => "Subjects found successfully"
                ]
            );
        } catch(Exception $e) {
            return $this->failedResponse('ERR008', $e->getMessage());
        }
        
    }
}
