<?php

namespace frontend\modules\admin\controllers\modules;

/**
 * Description of MakerController
 *
 * @author Pawan Kumar
 */
class MakerController extends \frontend\modules\admin\controllers\AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMakerUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new StudentSearch;
        $dataProvider = $searchModel->searchForMaker(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionEdit($guid)
    {
        $model = \common\models\Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return $this->render('edit', ['model' => $model]);
    }
    
    
    public function generateEnrollment($studentId)
    {
        $studentModel = \common\models\Student::findById($studentId);

        if ($studentModel['stream_code'] !== 1) {
            $streamCode = 93;
            $regionDigit = substr($studentModel['region_code'], -2);
            $academicYearDigit = substr($studentModel['academic_year_code'], -2);
            $courseDigit = $studentModel['course_code'];
        }
    }
    
    public function generateFirstStreamEnrollment($studentId)
    {
        $studentModel = \common\models\Student::findById($studentId);
        if ($studentModel == NULL) {
            return FALSE;
        }

        $studentCenterModel = \common\models\StudyCenter::findById($studentModel['study_center_id']);
        if ($studentCenterModel == NULL) {
            return FALSE;
        }
        
    //    $unqiueEnrollment = $studentCenterModel['']
    }

    private function _genesrateEnrollmentNo($id, $study_center_id) {
        $this->loadModel('Registration');
        $this->Registration->recursive = -1;
        $all = $this->Registration->find('first', array(
            'conditions' => array('Registration.id' => $id),
            'fields' => array('id', 'course_id', 'stream_id', 'created')));
        $date = strtotime($all['Registration']['created']);
        $course_id = $all['Registration']['course_id'];
        $this->loadModel('StudyCenter');
        $this->StudyCenter->recursive = -1;
        $study_center_data = $this->StudyCenter->find('first', array('conditions' => array('StudyCenter.id' => $study_center_id), 'fields' => array('id', 'nccode')));
        $study_centre_code = $study_center_data['StudyCenter']['nccode'];
        $admission_yr = date('y', $date);
        $sixth = $all['Registration']['course_id'] == SECONDARY_COURSE_ID ? SECONDARY_COURSE_ID_REF_NO : SENIOR_SECONDARY_COURSE_ID_REF_NO;
        $reference_no = $study_centre_code . $admission_yr . $sixth;

        $query = "UPDATE 
                        registrations as u, (SELECT CONCAT('$reference_no', LPAD(IFNULL(SUBSTR(MAX(enrollment_no),10, 3), 0) + 1, 3, 0)) AS field from registrations where course_id = '{$course_id}' and study_center_id = '{$study_center_id}' ) as mu
                        SET u.enrollment_no = mu.field   
                        where id = $id;";

        $this->RegionalCenter->query($query);
        return true;
    }
    private function _generateEnrollmentNo($id, $study_center_id)
    {
        $this->loadModel('Registration');
        $this->Registration->recursive = -1;
        $all = $this->Registration->find('first', array(
            'conditions' => array('Registration.id' => $id),
            'fields' => array('id', 'course_id', 'stream_id', 'created')));
        $date = strtotime($all['Registration']['created']);
        $course_id = $all['Registration']['course_id'];
        $this->loadModel('StudyCenter');
        $this->StudyCenter->recursive = -1;
        $study_center_data = $this->StudyCenter->find('first', array('conditions' => array('StudyCenter.id' => $study_center_id), 'fields' => array('id', 'nccode')));
        $study_centre_code = $study_center_data['StudyCenter']['nccode'];
        $admission_yr = date('y', $date);
        $sixth = $all['Registration']['course_id'] == SECONDARY_COURSE_ID ? SECONDARY_COURSE_ID_REF_NO : SENIOR_SECONDARY_COURSE_ID_REF_NO;
        $reference_no = $study_centre_code . $admission_yr . $sixth;

        $query = "UPDATE 
                        registrations as u, (SELECT CONCAT('$reference_no', LPAD(IFNULL(SUBSTR(MAX(enrollment_no),10, 3), 0) + 1, 3, 0)) AS field from registrations where course_id = '{$course_id}' and study_center_id = '{$study_center_id}' ) as mu
                        SET u.enrollment_no = mu.field   
                        where id = $id;";

        $this->RegionalCenter->query($query);
        return true;
    }

}
