<?php

namespace backend\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Permission;
use backend\models\TocForm;
use common\models\Student;
use common\models\StudentSubject;
use common\models\search\TocSearch;
use common\models\StudentPreviousSubject;
use backend\models\toc\UploadMarkshhetForm;
use backend\models\toc\CommentModelForm;
use common\models\Board;
use frontend\models\RegistrationForm;
use common\models\Subject;
use common\models\AuthItem;

/**
 * Description of TocaManager
 *
 * @author HP
 */
class TocManagerController extends AdminController
{
    public $regionalCode;
    
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasMakerRole() 
        //         && !Yii::$app->user->hasJDSSSRole() && !Yii::$app->user->hasOnDemandMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_MANAGER_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if(Yii::$app->user->hasMakerRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
        }
        
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        $searchModel = new TocSearch;
        $model = new UploadMarkshhetForm;
        $commentModel = new CommentModelForm;
        if (!empty($this->regionalCode)) {
            $searchModel->regional_code = $this->regionalCode;
        }
        $searchModel->blank_grid = false;
        $queryParams = \Yii::$app->request->queryParams;
        if(empty($queryParams)){
            $searchModel->blank_grid = true;
            $this->setSuccessMessage('Please select the filters to view TOC data');
        }
        $dataProvider = $searchModel->search($queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'regionalCode' => $this->regionalCode,
            'model' => $model,
            'commentModel' => $commentModel
        ]);
    }
    
    public function actionExportList()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_EXPORT_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postData = Yii::$app->request->post();
        
        if(empty($postData['studentIds'])){
            throw new \components\exceptions\AppException('You have not selected any students for export');
        }
        $studentData = \yii\helpers\Json::decode("[".$postData['studentIds']."]");
        $records = [];
        foreach ($studentData as $key => $value) {
            $model = StudentPreviousSubject::findByStudentId($value['student_id'], [
                'selectCols' => [
                    'student_previous_subject.*', 
                    'student.regional_code', 
                    'student.reference_no', 
                    'student.enrollment_no',
                    'student.previous_board',
                    'student.previous_year_of_passing',
                    'student.previous_roll_number'
                ],
                'subjectCode' => $value['subject_code'],
                'joinStudent' => TRUE
            ]);
            $records[] = $model;
        }
        $boardList = Board::getBoardDropdown();
        $yearList = RegistrationForm::getYear();
        $statusList = StudentSubject::getTocStatus();
        $subjectList = Subject::getSubjectDropdown();
        $filename = "TocList" . time() . '.csv';
        $headerFields = [
            0  => 'RC',
            1  => 'Reference No',
            2  => 'Enrollment No',
            3  => 'Prev. Board',
            4  => 'Prev. Year',
            5  => 'Prev. Roll No',
            6  => 'Subject Code',
            7  => 'Subject Name',
            8  => 'Theory Marks',
            9  => 'Practical Marks',
            10 => 'Total Marks',
            11 => 'TOC Status',
        ];

        $output = "";
        for ($f = 0; $f < count($headerFields); $f++) {
            $output .= '"' . $headerFields[$f] . '",';
        }
        
        $output .= "\r\n";
        if(!empty($records)){
            foreach ($records as $record) {
                $year = !empty($yearList[$record['previous_year_of_passing']]) ? $yearList[$record['previous_year_of_passing']] : '';
                
                $output .= '"' . $record['regional_code'] . '",';
                $output .= '"' . $record['reference_no'] . '",';
                $output .= '"' . $record['enrollment_no'] . '",';
                $output .= '"' . $boardList[$record['previous_board']] . '",';
                $output .= '"' . $year . '",';
                $output .= '"' . $record['previous_roll_number'] . '",';
                $output .= '"' . $record['subject_code'] . '",';
                $output .= '"' . $subjectList[$record['subject_code']] . '",';
                $output .= '"' . $record['transfer_of_credit_thory_mark'] . '",';
                $output .= '"' . $record['transfer_of_credit_practical_mark'] . '",';
                $output .= '"' . ($record['transfer_of_credit_thory_mark'] + $record['transfer_of_credit_practical_mark']) . '",';
                $output .= '"' . $statusList[$record['transfer_of_credit_status']] . '",';
                $output .= "\r\n";
            }
        }
        $response = Yii::$app->getResponse();
        $response->setDownloadHeaders($filename);
        $response->content = $output;
        
    }


    public function actionUploadFile()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_UPLOAD_FILE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new UploadMarkshhetForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('Failed marksheet status updated successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }
        }
    }
    
    public function actionMarksheetStatus($studentId = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MARKSHEET_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try{
            $studentModel = Student::findById($studentId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($studentModel === NULL) {
                throw new \components\exceptions\AppException("Invalid Student!");
            }
            $status = ($studentModel->marksheet_received == student::MARSHEET_RECEIVED_YES) ? 0 : 1;
            $studentModel->marksheet_received = $status;
            $studentModel->save(true, ['marksheet_received']);
            
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionAddComment()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ADD_COMMENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new CommentModelForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('Comment added successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }
        }
    }


    private function addMarks($studentId, $params = [])
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ADD_MARKS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try{
            if (empty($params['marks'])) {
                throw new \components\exceptions\AppException('Marks cannot be empty');
            }
            $studentSubject = StudentSubject::findByStudentId($studentId, [
                'subjectCode' => $params['subjectCode'],
                'isToc' => StudentSubject::IS_TOC_YES,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if(empty($studentSubject)){
                throw new \components\exceptions\AppException('No subject with TOC yes found for subject code-'.$params['subjectCode']);
            }

            $studentPreviousSubject = StudentPreviousSubject::findByStudentId($studentId, [
                'subjectCode' => $params['subjectCode'],
                'isToc' => StudentPreviousSubject::IS_TOC_YES,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if(empty($studentPreviousSubject)){
                throw new \components\exceptions\AppException('No previous subject with TOC yes found for subject code-'.$params['subjectCode']);
            }
            
            if($params['type'] == StudentSubject::TYPE_THEORY){
                $studentSubject->transfer_of_credit_theory_mark = $params['marks'];
                $studentPreviousSubject->transfer_of_credit_thory_mark = $params['marks'];
                $studentSubject->save(true, ['transfer_of_credit_theory_mark']);
                $studentPreviousSubject->save(true, ['transfer_of_credit_thory_mark']);
            }else{
                $studentSubject->transfer_of_credit_practical_mark = $params['marks'] == 'null' ? NULL : $params['marks'];
                $studentPreviousSubject->transfer_of_credit_practical_mark = $params['marks'] == 'null' ? NULL : $params['marks'];
                $studentSubject->save(true, ['transfer_of_credit_practical_mark']);
                $studentPreviousSubject->save(true, ['transfer_of_credit_practical_mark']);
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    private function updateStatus($studentId, $params = [])
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::UPDATE_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try{ 
            $studentSubject = StudentSubject::findByStudentId($studentId, [
                'subjectCode' => $params['subjectCode'],
                'isToc' => StudentSubject::IS_TOC_YES,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if(empty($studentSubject)){
                throw new \components\exceptions\AppException('No subject with TOC yes found for subject code-'.$params['subjectCode']);
            }

            $studentPreviousSubject = StudentPreviousSubject::findByStudentId($studentId, [
                'subjectCode' => $params['subjectCode'],
                'isToc' => StudentPreviousSubject::IS_TOC_YES,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if(empty($studentPreviousSubject)){
                throw new \components\exceptions\AppException('No previous subject with TOC yes found for subject code-'.$params['subjectCode']);
            }
            
            $studentPreviousSubject->transfer_of_credit_status = $params['status'];
            if($studentPreviousSubject->save(true, ['transfer_of_credit_status'])){
                if($params['status'] == StudentSubject::TOC_STATUS_REJECTED){
                    $studentSubject->delete();
                }else{
                    $studentSubject->transfer_of_credit_status = $params['status'];
                    $studentSubject->save(true, ['transfer_of_credit_status']);
                }
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionUpdateDetails()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_UPDATE_DETAILS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postData = Yii::$app->request->post();
//        pr($postData);
        try{
            if (empty($postData['board']) || empty($postData['year']) || empty($postData['roll_no'])) {
                throw new \components\exceptions\AppException('previous details cannot be empty');
            }
            $studentModel = Student::findById($postData['studentId'], [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if(empty($studentModel)){
                throw new \components\exceptions\AppException('Invalid Student Id');
            }
            
            $studentModel->previous_board = $postData['board'];
            $studentModel->previous_year_of_passing = $postData['year'];
            $studentModel->previous_roll_number = $postData['roll_no'];
            if(!$studentModel->save(true, ['previous_board', 'previous_year_of_passing', 'previous_roll_number'])){
                throw new \components\exceptions\AppException('Previous details can not be saved');
            }
            
            $theoryParams = [
                'marks' => $postData['th'],
                'type' =>  StudentSubject::TYPE_THEORY,
                'subjectCode' => $postData['subjectCode']
            ];
            
            $this->addMarks($postData['studentId'], $theoryParams);
            
            $practicalParams = [
                'marks' => !empty($postData['pr']) ? $postData['pr'] : 'null',
                'type' =>  StudentSubject::TYPE_PRACTICAL,
                'subjectCode' => $postData['subjectCode']
            ];
            $this->addMarks($postData['studentId'], $practicalParams);
            
            $statusParams = [
                'status' => $postData['status'],
                'subjectCode' => $postData['subjectCode']
            ];
            $this->updateStatus($postData['studentId'], $statusParams);
            
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return \components\Helper::outputJsonResponse([
            'success' => 1
        ]);
    }
    
    public function actionImport()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_IMPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new TocForm;
        
        if(Yii::$app->request->isPost){
            if ($model->load(Yii::$app->request->post())) {
                $tocUpdate =  $model->save();
                $message = 'success -'.$tocUpdate['success'].' and failed - '.$tocUpdate['failed'];
                $this->setSuccessMessage($message);
                return $this->refresh();
            }
        }
        return $this->render('import',[
            'model' => $model
        ]);
    }
    
    public function actionDownloadTemplate()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_IMPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $output = '';
        $filename = "student_toc_template_".time().'.csv';
        $headerFields = ['ENROLLMENT NO','SUBJECT CODE','STATUS(1- Approved, 2- Rejected)','COMMENT'];
        for ($f = 0; $f < count($headerFields); $f++):
            $output .= '"' . $headerFields[$f] . '",';
        endfor;
        $output .="\r\n";
        header('Content0-type: text/csv');
        header('Content-Disposition: attachment; filename='.$filename);
        print $output;
        Yii::$app->end();
    }


    public function actionExport()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_EXPORT_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new TocForm();
        if(!empty($this->regionalCode)){
            $model->regional_code = $this->regionalCode;
        }
        if(Yii::$app->request->isPost){
            $params = Yii::$app->request->post();
            $records = $model->getExportData($params);
            if($params['TocForm']['type'] == TocForm::TYPE_TXT){
                return $this->exportTxt($records);
            }
            if(!empty($records)){
                $statusList = StudentSubject::getTocStatus();
                $subjects = \common\models\Subject::getSubjectDropdown();
                $output = '';
                $filename = "student_toc_".time().'.csv';
                $headerFields = ['REF_N', 'ENROL_N', 'SUBJECT_CODE', 'SUBJECT', 'TH_MARKS', 'PR_MARKS', 'TOTAL', 'STATUS'];
                for ($f = 0; $f < count($headerFields); $f++):
                    $output .= '"' . $headerFields[$f] . '",';
                endfor;
                $output .="\r\n";
                
                foreach($records as $data){
                    $output .= '"'.$data['reference_no'].'",';
                    $output .= '"'.$data['enrollment_no'].'",';                  
                    $output .= '"'.$data['subject_code'].'",';
                    $output .= '"'.$subjects[$data['subject_code']].'",';
                    $output .= '"'.$data['transfer_of_credit_thory_mark'].'",';
                    $output .= '"'.$data['transfer_of_credit_practical_mark'].'",';
                    $output .= '"'.($data['transfer_of_credit_thory_mark'] + $data['transfer_of_credit_practical_mark']).'",';
                    $output .= '"'.$statusList[$data['transfer_of_credit_status']].'",';
                    $output .= "\r\n";
                }
                
                header('Content0-type: text/csv');
                header('Content-Disposition: attachment; filename='.$filename);
                print $output;
                Yii::$app->end();
            }
        }
        
        return $this->render('export',[
            'model' => $model
        ]);
        
    }
    
    private function exportTxt($records)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_EXPORT_TXT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if(!empty($records)){
            $list = [];
            foreach ($records as $record) {
                $list[$record['student_id']]['reference_no'] = $record['reference_no'];
                $list[$record['student_id']]['enrollment_no'] = $record['enrollment_no'];
                $list[$record['student_id']]['previous_board'] = $record['previous_board'];
                $list[$record['student_id']]['previous_year_of_passing'] = $record['previous_year_of_passing'];
                $list[$record['student_id']]['previous_roll_number'] = $record['previous_roll_number'];
                $list[$record['student_id']]['name'] = $record['name'];
                $list[$record['student_id']]['subjectList'][] = [
                    'subject_code' => $record['subject_code'],
                    'theory_marks' => $record['transfer_of_credit_thory_mark'],
                    'practical_mark' => $record['transfer_of_credit_practical_mark']
                ];
            }
            $output = "";
            $filename = "student_toc_".time().'.txt';
            $output .= "SLNO. ENROL       NAME                        SUB1  TH1  PR1  TOT1  SUB2  TH2  PR2  TOT2  SUB3  TH3  PR3  TOT3  SUB4  TH4  PR4  TOT4"."\n";
            $output .= "            OLD ROLL/BOARD/YEAR                                                                                                     "."\n";
            $output .= "------------------------------------------------------------------------------------------------------------------------------------"."\n";
            $i = 0;
            foreach ($list as $key => $value) {
                $totalSpace = 46;
                $firstLine = str_pad(++$i, 4, '0', STR_PAD_LEFT). "  " . $value['enrollment_no']. " ". $value['name'];
                $whiteSpac = ($totalSpace-strlen($firstLine));
                $output .= $firstLine;
                for($j = 0; $j < $whiteSpac; $j++){
                    $output .= " ";
                }
                foreach ($value['subjectList'] as $key => $val) {
                    if($key > 0){
                        $output .= "   ";
                    }
                    $practicalMarks = !empty($val['practical_mark']) ? (int)$val['practical_mark'] : '  ';
                    $output .= $val['subject_code']. "   ". (int)$val['theory_marks']. "   ". $practicalMarks. "   " .str_pad(((int)$val['theory_marks']+(int)$val['practical_mark']), 3, '0', STR_PAD_LEFT);
                }
                $output .= "\n";
                $output .= $value['reference_no']. "   ". $value['previous_roll_number']. "  " .$value['previous_board']. "  ".$value['previous_year_of_passing'];
                $output .= "\n";
                $output .= "\n";
            }
            $output .="\n";
            header('Content0-type: text/plain');
            header('Content-Disposition: attachment; filename='.$filename);
            print $output;
            exit;        
        }
    }


    public function actionExportRaw()
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() 
        //         && !Yii::$app->user->hasOnDemandMakerRole() && !Yii:: $app->user->hasMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::TOC_EXPORT_RAW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $validate = TRUE;
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $blockCode = $postParams['block_code'];
            $academicYearCode = $postParams['academic_year_code'];
            
            $regionalCode = NULL;
            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
                $regionalCode = isset($postParams['regional_code']) ? $postParams['regional_code'] : NULL ;
            }
            
            if (Yii::$app->user->hasMakerRole()) {
                $regionalCode = (int) $this->regionalCode;
            }
            
            $fromDate = !empty($postParams['from_date'])? "'".\components\Helper::convertNetworkTimeZone(strtotime($postParams['from_date']), 'Y-m-d', Yii::$app->timeZone, 'UTC') ."'" : "NULL";
            $toDate = !empty($postParams['to_date'])? "'". \components\Helper::convertNetworkTimeZone(strtotime($postParams['to_date']), 'Y-m-d', Yii::$app->timeZone, 'UTC')."'" : "NULL";
            $academicYearModel = \common\models\AcademicYear::findByCode($academicYearCode);
            if ($academicYearModel == NULL) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! You are trying to export invalid academic year data.");
            }
            
            $blockModel = \common\models\Block::findByCode($blockCode);
            if ($blockModel == NULL) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! You are trying to export invalid block data.");
            }

            if ($validate) {
                if (\yii\helpers\ArrayHelper::isIn($blockCode, [\common\models\BLOCK::STREAM_1BLOCK_1_CODE, \common\models\Block::STREAM_1BLOCK_2_CODE, \common\models\Block::STREAM_2_BLOCK])) {
                    $allowExamDate = FALSE;
                }
                else {
                    $allowExamDate = TRUE;
                }
                $exportData = $this->getTOCData($academicYearCode, $blockCode, $fromDate, $toDate, $regionalCode, $allowExamDate);
                
                if(!empty($exportData)) {
                   $this->exportTocData($exportData, $allowExamDate); 
                }
                else {
                    $this->setErrorMessage("Oops! No record found.");
                }
            }
        }
        return $this->render('export-raw', ['tab' => 'tocTab']);
    }
    
    private function getTOCData($academicYearCode, $blockCode, $fromDate, $toDate, $regionalCode, $allowExamDate = FALSE)
    {
        if(empty($regionalCode)){
            $regionalCode = 'NULL';
        }
        
        $studentModel = TocForm::getExportRawData($academicYearCode, $blockCode, $fromDate, $toDate, $regionalCode);
       
//        $query = "call sp_toc_export({$fromDate}, {$toDate}, '{$blockCode}', '{$academicYearCode}', $regionalCode)";
//        $studentModel = YII::$app->db->createCommand($query)->queryAll();
   
        if ($studentModel == NULL || empty($studentModel)) {
            $this->setErrorMessage("Sorry, No Student toc records found.");
            return FALSE;
        }

        $studentArr = $this->setTOCRecords($studentModel, $allowExamDate);
        return $studentArr;
    }
    
    private function setTOCRecords($studentModel, $allowExamDate = false){
        $studentArr = [];
        foreach ($studentModel as $student) {
            if (!\yii\helpers\ArrayHelper::keyExists($student['enrollment_no'], $studentArr)) {
                $studentArr[$student['enrollment_no']] = [
                    'name' => $student['name'],
                    'enrollment_no' => $student['enrollment_no'],
                    'reference_no' => $student['reference_no'],
                    'regionalCode' => $student['regionalCode'],
                    'regionalName' => $student['regionalName'],
                    'boardName' => $student['boardName'],
                    'boardCode' => $student['boardCode'],
                    'previous_board' => $student['previous_board'],
                    'previous_roll_number' => $student['previous_roll_number'],
                    'previous_year_of_passing' => $student['previous_year_of_passing'],
                ];
            }
            if($allowExamDate){
                $studentArr[$student['enrollment_no']]['confirm_date'] = $student['confirm_date'];
            }
            

            $studentArr[$student['enrollment_no']]['toc'][$student['subject_code']] = [
                'subject_code' => $student['subject_code'],
                'subject_name' => $student['subject_name'],
                'transfer_of_credit_thory_mark' => $student['transfer_of_credit_thory_mark'],
                'transfer_of_credit_practical_mark' => $student['transfer_of_credit_practical_mark'],
                'total' => number_format(($student['transfer_of_credit_thory_mark'] + $student['transfer_of_credit_practical_mark']), 2)
            ];
        }
        return $studentArr;
    }
    
    private function exportTocData($students, $allowExamDate)
    {
        try {

            $output = "";
            $headerFields = [ 
                'SL','OLROLL', 'REF_NO','NAME', 'R_CODE', 'BOARD_CODE', 'BOARD NAME', 'OLD_ROLL','YR_PASS'
                ];
            
            if($allowExamDate) {
               $headerFields[] =  'EXAM DATE';
            }
            
            $headerSubjectFields = [
                'OLSUB1', 'SUBNAME1', 'OLMR11', 'OLMR31', 'OLTOT1',
                'OLSUB2', 'SUBNAME2', 'OLMR12', 'OLMR32', 'OLTOT2',
                'OLSUB3', 'SUBNAME3', 'OLMR13', 'OLMR33', 'OLTOT3',
                'OLSUB4', 'SUBNAME4', 'OLMR14', 'OLMR34', 'OLTOT4',
                'OLSUB5', 'SUBNAME5', 'OLMR15', 'OLMR35', 'OLTOT5',
            ];

            $headerFields = \yii\helpers\ArrayHelper::merge($headerFields, $headerSubjectFields);
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;
            
            foreach ($students as $student) {
                $output .= '"' . $i . '",';
                $output .= '"' . $student['enrollment_no'] . '",';
                $output .= '"' . $student['reference_no'] . '",';
                $output .= '"' . $student['name'] . '",';
                $output .= '"' . $student['regionalCode'].  '",';
                $output .= '"' . $student['boardCode'].  '",';
                $output .= '"' . $student['boardName'] .  '",';
                $output .= '"' . $student['previous_roll_number']. '",';
                $output .= '"' . $student['previous_year_of_passing'] . '",';
                if($allowExamDate) {
                     $output .= '"' . $student['confirm_date'] . '",';
                }
                if(!empty($student['toc'])) {
                    foreach($student['toc'] as $subject) {
                        $output .= '"' . $subject['subject_code'] . '",';
                        $output .= '"' . $subject['subject_name'] . '",';
                        $output .= '"' . $subject['transfer_of_credit_thory_mark'] . '",';
                        $output .= '"' . $subject['transfer_of_credit_practical_mark'] . '",';
                        $output .= '"' . $subject['total'] . '",';
                    }
                }
                $output .= "\r\n";
                $i++;
            }

            $filename = "toc_students_" . time() . '.csv';
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            print $output;
            exit;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
