<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace sdk\base;

/**
 * Description of Result
 *
 * @author Pawan Kumar
 */
class Result
{

    const LIMIT = 50;

    protected $params = [];

    /**
     * Get List of Results based on parameters
     * 
     * @param array $params
     * @return array
     */
    public function getAll($params = [])
    {
        $this->params = $params;
        $resultAQ = $this->query();

        $limit = isset($this->params['limit']) ? $this->params['limit'] : self::LIMIT;
        $offset = isset($this->params['offset']) ? $this->params['offset'] : 0;

        $resultAQ->limit($limit)
                ->offset($offset);

        if (isset($params['orderBy']) && !empty($params['orderBy'])) {
            $resultAQ->orderBy($params['orderBy']);
        }


        $results = $resultAQ->asArray()
                ->all();

        return $results;
    }

    /**
     * Get details of single Result
     * 
     * @param array $params
     * @return array
     */
    public function get($params = [])
    {
        $this->params = $params;
        $resultAQ = $this->query();
        $result = $resultAQ->asArray()->one();

        return $result;
    }

    /**
     * Build query for Result
     * 
     * @param array $params
     * @return sql query
     */
    protected function query()
    {
        try {
            $this->params['queryOnly'] = true;
            $this->params['joinResultSubject'] = 'innerJoin';
            $this->params['joinRegionalCenter'] = 'leftJoin';
            $this->params['joinExamCenter'] = 'leftJoin';
            $this->params['joinStudyCenter'] = 'leftJoin';
            $this->params['selectCols'] = [
                "result.*",
                "result_subject.id As resultSubjectId", 'result_subject.subject_code', 'result_subject.theory_marks', 'result_subject.practical_marks', 'result_subject.tma_marks', 'result_subject.total_marks', 'result_subject.is_result', 'result_subject.is_sub_exam_attempt',
                'regional.name As regionalCenterName',
                'exam_center.name As examCenterName',
                'study_center.name as studyCenterName'
            ];

            $query = \result\models\Result::findResultData($this->params);

            return $query;
        }
        catch (\Exception $ex) {
            throw new \Exception($ex->getMessage());
        }
    }

    /**
     * Build Result array
     * 
     * @param array $result
     * @return array
     */
    protected function buildArray($resultModel)
    {
        if (empty($resultModel)) {
            return [];
        }

        $result = [];
        $result['id'] = $resultModel['id'];
        $result['guid'] = $resultModel['guid'];
        $result['enrollment'] = $resultModel['enrollment_no'];
        $result['studentName'] = $resultModel['student_name'];
        $result['fatherName'] = $resultModel['father_name'];
        $result['motherName'] = $resultModel['mother_name'];
        $result['guardianName'] = $resultModel['guardian_name'];
        $result['dateOfBirth'] = $resultModel['date_of_birth'];
        $result['finalResult'] = $resultModel['final_result'];
        $result['examMonth'] = $resultModel['exam_month'];
        $result['penaltyTag'] = $resultModel['penalty_tag'];
        $result['isImprovement'] = $resultModel['is_improvement'];

        $result['subjects'] = [
            'resultSubjectId' => $resultModel['resultSubjectId'],
            'subjectCode' => $resultModel['subject_code'],
            'theoryMarks' => $resultModel['theory_marks'],
            'practicalMarks' => $resultModel['practical_marks'],
            'tmaMarks' => $resultModel['tma_marks'],
            'totalMarks' => $resultModel['total_marks'],
            'isResult' => $resultModel['is_result'],
            'isSubExamAttempt' => $resultModel['is_sub_exam_attempt'],
        ];

        $result['regionalCenter'] = [];
        if (!empty($result['regional_code'])) {
            $result['regionalCenter'] = [
                'code' => $result['regional_code'],
                'name' => $result['regionalCenterName']
            ];
        }

        $result['examCenter'] = [];
        if (!empty($result['exam_center_code'])) {
            $result['examCenter'] = [
                'code' => $result['exam_center_code'],
                'name' => $result['examCenterName']
            ];
        }


        $result['studyCenter'] = [];
        if (!empty($result['study_center_code'])) {
            $result['studyCenter'] = [
                'code' => $result['study_center_code'],
                'name' => $result['studyCenterName']
            ];
        }

        return $result;
    }

}
