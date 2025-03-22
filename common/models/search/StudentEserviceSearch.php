<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentEservice;
use common\models\Student;
use common\models\Eservice;


/**
 * Description of StudentEserviceSearch
 *
 * @author Anshita
 */
class StudentEserviceSearch extends StudentEservice
{

    public $status;
    public $delivery_mode;
    public $from_date;
    public $to_date;
    public $regional_code;
    public $reference_no;
    public $enrollment_no;
    public $student_name;
    public $academic_year_code;
    public $course_code;
    public $block_code;
    public $stream_code;
    public $student_id;
    public $request_year;
    public $result_status;
    public $application_status;
    public $result_declared;
    public $approved_from_date;
    public $approved_to_date;


    public $approved = FALSE;

    /**
     * * @inheritdoc
     */
    public function rules()
    {
        return [
            [['eservice_id', 'status', 'delivery_mode', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'request_year', 'regional_code', 'result_status', 'application_status', 'result_declared'], 'integer'],
            [['created_on', 'request_id', 'from_date', 'to_date', 'approved_from_date', 'approved_to_date'], 'safe'],
            [['reference_no', 'enrollment_no', 'student_name'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $options = [], $dataArr = false, $addressArr = FALSE)
    {
        $mmlist = array_keys(Eservice::getMMList());
        //print_r($mmlist);exit;
        $query = StudentEservice::find();

        if ($dataArr) {
            $query->select(
                'eservice.title, student.academic_year_code, student.name, course.name as course_name, student.enrollment_no, '
                    . 'student.course_code as studentCourseCode'
                    . 'student.academic_year_code as academicYearCode'
                    . 'student.reference_no, FROM_UNIXTIME(student_eservice.created_on), student_eservice.request_id, '
                    . 'student_eservice.previous_details, student_eservice.updated_details, '
                    . 'CASE WHEN(student_eservice.status = 1) THEN "Approved" '
                    . 'WHEN(student_eservice.status = 2) THEN "Rejected" '
                    . 'WHEN(student_eservice.status = 3) THEN "Verified" '
                    . 'WHEN(student_eservice.status = 4) THEN "ReVerified" '
                    . 'WHEN(student_eservice.status = 5) THEN "Final Verified" '
                    . 'WHEN(student_eservice.status = 6) THEN "Forwarded to SSS" '
                    . 'WHEN(student_eservice.status = 7) THEN "Forwarded to Eval Verifier" '
                    . 'WHEN(student_eservice.status = 8) THEN "Forwarded to Eval Approver" '
                    . 'WHEN(student_eservice.status = 10) THEN "Marked Master Name exists" '
                    . 'ELSE "Pending"  END  as status '

            );
        }

        if ($addressArr) {
            $postAddressEServicesIds = \common\models\Eservice::byPostAddressRequiredServicesList();
            $postAddressEServicesIds = implode(',', $postAddressEServicesIds);
            // updated_details
            $query->select([
                'eservice.title',
                'student.academic_year_code',
                'student.name',
                'course.name as course_name',
                'student.enrollment_no',
                'student.reference_no',
                new \yii\db\Expression('FROM_UNIXTIME(student_eservice.created_on)'),
                'student_eservice.request_id',
                'student_eservice.student_id',
                new \yii\db\Expression('
                   CASE WHEN student_eservice.eservice_id IN (' . $postAddressEServicesIds . ') THEN student_eservice.updated_details 
                   ELSE (
                        CASE WHEN `correspondenceAddress`.id THEN 
                            CONCAT_WS(", ",
                                NULLIF( `correspondenceAddress`.house_number ,""),
                                NULLIF( `correspondenceAddress`.street ,""),
                                NULLIF( `correspondenceAddress`.village ,""),
                                NULLIF( `correspondenceDistrict`.name ,""),
                                NULLIF( `correspondenceState`.name ,""),
                                NULLIF( `correspondenceCountry`.name ,""),
                                NULLIF( `correspondenceAddress`.pincode ,"")
                           )
                        ELSE 
                            CONCAT_WS(", ",
                                NULLIF( `permanentAddress`.house_number ,""),
                                NULLIF( `permanentAddress`.street ,""),
                                NULLIF( `permanentAddress`.village ,""),
                                NULLIF( `permanentDistrict`.name ,""),
                                NULLIF( `permanentState`.name ,""),
                                NULLIF( `permanentCountry`.name ,""),
                                NULLIF( `permanentAddress`.pincode ,"")
                           )
                        END
                    ) END AS postalAddress
                ')
            ]);

            $query->leftJoin('student_address correspondenceAddress', 'correspondenceAddress.student_id = student_eservice.student_id AND correspondenceAddress.address_type = 1');
            $query->leftJoin('district correspondenceDistrict', 'correspondenceDistrict.code = correspondenceAddress.district_code');
            $query->leftJoin('state correspondenceState', 'correspondenceState.code = correspondenceAddress.state_code');
            $query->leftJoin('country correspondenceCountry', 'correspondenceCountry.code = correspondenceAddress.country_code');

            $query->leftJoin('student_address permanentAddress', 'permanentAddress.student_id = student_eservice.student_id AND permanentAddress.address_type = 0');
            $query->leftJoin('district permanentDistrict', 'permanentDistrict.code = permanentAddress.district_code');
            $query->leftJoin('state permanentState', 'permanentState.code = permanentAddress.state_code');
            $query->leftJoin('country permanentCountry', 'permanentCountry.code = permanentAddress.country_code');
        }

        $query->select(
            \yii\helpers\ArrayHelper::merge(( !empty($query->select) ? $query->select : [] ), [
                'student_eservice.*',
                'student.academic_year_code as academicYearCode',
                'student.course_code as studentCourseCode',
                'student.name as studentName',
                'student.reference_no as referenceNo',
                'student.enrollment_no as enrollmentNo',
                'student.enrollment_no as studentGuid',
            ])
        );

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'status',
                    'request_id',
                    'name',
                    'academic_year_code',
                    'course_code',
                    'enrollment_no',
                    'eservice_id',
                    'reference_no',
                    'created_on',
                ],
                'defaultOrder' => ['created_on' => SORT_DESC],
            ]
        ]);

        $this->load($params);

        $query->innerJoin('student', 'student_eservice.student_id = student.id');

        if ($dataArr || $addressArr) {
            $query->innerJoin('course', 'course.code = student.course_code');
            $query->innerJoin('eservice', 'eservice.id = student_eservice.eservice_id');
        }


        $query->andWhere('student_eservice.student_fees_id IS NOT NULL');

        if (!empty($this->from_date)) {
            $fromDate = strtotime($this->from_date);
            $query->andWhere('student_eservice.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }

        if (!empty($this->to_date)) {
            $toDate = strtotime($this->to_date);
            $query->andWhere('student_eservice.created_on <= :toDate', [':toDate' => $toDate]);
        }

        if (!empty($this->approved_from_date)) {
            $query->innerJoin('student_activity', 'student_eservice.id = student_activity.student_eservice_id');
            $approvedFromDate = strtotime($this->approved_from_date);
            $query->andWhere('student_activity.created_on >= :approvedFromDate', [':approvedFromDate' => $approvedFromDate]);
            $query->andWhere('student_activity.application_status =:applicationStatus', [':applicationStatus' => \common\models\StudentEservice::STATUS_APPROVED]);
            $query->andWhere('student_eservice.status =:status', [':status' => StudentEservice::STATUS_APPROVED]);
        }

        if (!empty($this->approved_to_date)) {
            $approvedToDate = strtotime($this->approved_to_date);
            $query->andWhere('student_activity.created_on <= :approvedToDate', [':approvedToDate' => $approvedToDate]);
            $query->andWhere('student_activity.application_status =:applicationStatus', [':applicationStatus' => \common\models\StudentEservice::STATUS_APPROVED]);
            $query->andWhere('student_eservice.status =:status', [':status' => StudentEservice::STATUS_APPROVED]);
        }

        if (!empty($this->request_year)) {
            $query->andWhere(new \yii\db\Expression('FROM_UNIXTIME(student_eservice.created_on,"%Y")') . '= :createdAt', [':createdAt' => $this->request_year]);
        }

        if (!empty($this->result_status)) {
            if ($this->result_status == Student::IS_RESULT_ATTEMPTED) {
                $query->andWhere(['IN', 'student.is_result', [Student::IS_RESULT_ATTEMPTED, Student::IS_RESULT_FAIL_ATTEMPTED, Student::IS_RESULT_PASS_ATTEMPTED]]);
            } else {
                $query->andWhere(['NOT IN', 'student.is_result', [Student::IS_RESULT_ATTEMPTED, Student::IS_RESULT_FAIL_ATTEMPTED, Student::IS_RESULT_PASS_ATTEMPTED]]);
            }
        }

        if (!empty($this->result_declared)) {
            if ($this->result_declared == Student::RESULT_NOT_DECLARED) {
                $query->andWhere(['IN', 'student.is_result', [Student::IS_RESULT_BLOCKED_NO]]);
            } else {
                $query->andWhere(['NOT IN', 'student.is_result', [Student::IS_RESULT_BLOCKED_NO]]);
            }
        }

        $query->andFilterWhere([
            'student.academic_year_code' => $this->academic_year_code,
            'student.course_code' => $this->course_code,
            'student.block_code' => $this->block_code,
            'status' => $this->status,
            'delivery_mode' => $this->delivery_mode,
            'student.enrollment_no' => $this->enrollment_no,
            'student.reference_no' => $this->reference_no,
            'student.application_status' => $this->application_status,
            'eservice_id' => $this->eservice_id,
            'student_id' => $this->student_id,

        ]);

        if ($addressArr) {
            $query->andWhere('student_eservice.status =:status', [':status' => StudentEservice::STATUS_APPROVED]);
            $query->andWhere('student_eservice.delivery_mode =:deliveryMode', [':deliveryMode' => Eservice::DELIVERY_BY_POST]);
        }

        if (!empty($this->stream_code)) {
            if (strlen($this->stream_code) > 1) {
                $arr = str_split($this->stream_code);
                $streamCode = $arr[0];
                $blockCode = $arr[1];
                $query->andFilterWhere([
                    'student.stream_code' => $streamCode,
                    'student.block_code' => $this->stream_code
                ]);
            } else {
                $query->andFilterWhere(['student.stream_code' => $this->stream_code]);
            }
        }

        $query->andFilterWhere(['like', 'student_eservice.request_id', $this->request_id]);
        $query->andFilterWhere(['like', 'student.name', $this->student_name]);

        // Verifier Data Restrictions
        if (
            Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()
            || Yii::$app->user->hasStudentEserviceMakerRole()
            || Yii::$app->user->hasStudentEserviceVerifierRole()
        ) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
            $query->andWhere(['IN', 'student.stream_code', [
                \common\models\Stream::STREAM_1CODE,
                \common\models\Stream::STREAM_2CODE,
                \common\models\Stream::STREAM_3CODE,
                \common\models\Stream::STREAM_4CODE,
                \common\models\Stream::STREAM_5CODE
            ]]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        }

        // Verifier Data Restrictions
        if (Yii::$app->user->hasStudentEserviceViewerRole()) {
            //$query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
            //$query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE]]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            $query->andWhere(['IN', 'student_eservice.eservice_id', $mmlist]);
        }


        // Verifier Data Restrictions
        if (Yii::$app->user->hasStudentEserviceApproverRole() && !empty($this->regional_code)) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
            //$query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE]]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        }

        //On Demand Data Restrictions
        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            $query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE]]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        }

        //Regional Center filter for Admin & SubAdmin
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }
        }

        // Asst SSS & SO SSS can see ony not approved list
        if (Yii::$app->user->hasAsstSSSRole() || Yii::$app->user->hasSOSSSRole()) {
            $query->andWhere('student_eservice.status !=:status', [':status' => StudentEservice::STATUS_APPROVED]);
            //$query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE]]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        }

        if (Yii::$app->user->hasJDSSSRole()) {
            //$query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE, \common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE]]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        }

        if ((Yii::$app->user->hasAsstSSSRole() || Yii::$app->user->hasSOSSSRole() || Yii::$app->user->hasJDSSSRole() || Yii::$app->user->hasStudentEserviceApproverRole())  && !empty($this->regional_code)) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
        }

        if (Yii::$app->user->hasEvalVerifierRole() || Yii::$app->user->hasEvalApproverRole()) {
            $query->andWhere('student_eservice.status =:status', [':status' => StudentEservice::STATUS_APPROVED]);
            $query->andWhere(['IN', 'student_eservice.eservice_id', [
                \common\models\Eservice::NAME_CHANGE,
                \common\models\Eservice::FATHER_NAME_CHANGE,
                \common\models\Eservice::MOTHER_NAME_CHANGE,
                \common\models\Eservice::DOB_CHANGE,
                \common\models\Eservice::PHOTOGRAPH_CHANGE
            ]]);
            $query->andWhere(['NOT IN', 'student.is_result', [Student::IS_RESULT_BLOCKED_NO]]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        }

        //        if (Yii::$app->user->hasEvalApproverRole()) {
        //            $query->andWhere('student_eservice.status =:status', [':status' => StudentEservice::STATUS_FORWARDED_EVAL_APPROVER]);
        //            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        //        }
        //print_r($query->createCommand()->getRawSql());exit;
        if ($dataArr || $addressArr) {
            return $query->asArray()->all();
        }

        return $dataProvider;
    }
}
