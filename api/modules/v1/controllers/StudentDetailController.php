<?php
namespace api\modules\v1\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;

class StudentDetailController extends BaseApiController
{
    public function beforeAction($action) {
        $this->postType = FALSE;
        $this->encryption = FALSE;
        $this->basicAuthorization = FALSE;
        $this->roleDetails = FALSE;
        $request = Yii::$app->request;
        $secretAuthToken = $request->getHeaders()->get('X-Mpdd-Token');

       if (empty($secretAuthToken)) {
           return $this->handleFailure('ERR120');
       }
       // secret key authorization header
       if ($secretAuthToken !== \Yii::$app->params['X-Mpdd-Token']) {
          return  $this->handleFailure('ERR121');
       }
        return parent::beforeAction($action);
    }

    public function actionGetDetailByReference()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001', 'No Argument Passed');
        }

        $referenceNosJson = \Yii::$app->request->post('referenceNumbers');
        $referenceNos = json_decode($referenceNosJson);
        if(empty($referenceNos) && !is_array($referenceNos)){
            return $this->failedResponse('ERR001', 'No Reference No found');;
            // add error msg here
        }
        $queryParams = [
            'selectCols' => [
                            'id',
                            'reference_no AS referenceNumber',
                            'name',
                            'student_profile.is_books_sent AS isBookSent',
                            'course_code AS courseCode',
                            'medium_code AS MediumCode'
            ],
            'referenceNo' => $referenceNos,
            'joinStudentProfile' => 'innerJoin',
            'resultCount' => ModelCache::RETURN_ALL

        ];

        $studentData = Student::findByKeys($queryParams);

        if(empty($studentData)){
            return $this->failedResponse('ERR002', 'Invalid reference nos.');;
            // invalid reference nos
        }
        $j = 0;
        foreach($studentData as $student){
            $studentSubjects = StudentSubject::findByStudentId($student['id'], ['resultCount' => ModelCache::RETURN_ALL]);
            if(!empty($studentSubjects)){
                $i = 1;
                foreach($studentSubjects as $studentSubject){
                    $studentData[$j]['subjects'][$i] = $studentSubject['subject_code'];
                    $i++;
                }
            }
            unset($studentData[$j]['id']);
            $j++;
        }

        return $this->successReponse($this->statusCode,  [
            'student' => $studentData,

        ]
    );

    }
}