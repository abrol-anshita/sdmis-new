<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "existing_student".
 *
 * @property int $id
 * @property string|null $REGION
 * @property string|null $AADHAAR
 * @property string|null $AI_NO1
 * @property string|null $AI_NO2
 * @property string|null $AI_NO3
 * @property string|null $AINO_N
 * @property string|null $ENROL
 * @property string|null $ENROL_N
 * @property string|null $NAME
 * @property string|null $FNAME
 * @property string|null $MNAME
 * @property string|null $GNAME
 * @property string|null $ADD1
 * @property string|null $ADD2
 * @property string|null $ADD3
 * @property string|null $ADD4
 * @property string|null $DISTT
 * @property string|null $STATE
 * @property int|null $DTCODE
 * @property int|null $STCODE
 * @property float|null $PIN
 * @property string|null $E_MAIL
 * @property string|null $BDATE
 * @property string|null $TELE
 * @property string|null $MOBILE
 * @property float|null $SEX
 * @property int|null $social_class_id
 * @property int|null $disability_id
 * @property int|null $disadvantaged_group_id
 * @property int|null $is_exserviceman
 * @property float|null $ORPHAN
 * @property float|null $BACK_CLASS
 * @property float|null $COURSE
 * @property float|null $MEDIUM
 * @property float|null $M_TONGUE
 * @property float|null $NATIONAL
 * @property float|null $RELIGION
 * @property float|null $EDU_QUA
 * @property float|null $EDU_QUA_F
 * @property float|null $EDU_QUA_M
 * @property float|null $CTY_VILL
 * @property float|null $GEO_GRA
 * @property float|null $EMP
 * @property float|null $EXTRA_CU
 * @property float|null $INCOME
 * @property string|null $SUBJECT1
 * @property string|null $EXT_STAT_1
 * @property string|null $SUBJECT2
 * @property string|null $EXT_STAT_2
 * @property string|null $SUBJECT3
 * @property string|null $EXT_STAT_3
 * @property string|null $SUBJECT4
 * @property string|null $EXT_STAT_4
 * @property string|null $SUBJECT5
 * @property string|null $EXT_STAT_5
 * @property string|null $ADDSUB1
 * @property string|null $EXT_STAT_6
 * @property string|null $ADDSUB2
 * @property string|null $EXT_STAT_7
 * @property float|null $YR_PASS_X
 * @property string|null $ROLLNO
 * @property string|null $BOARD_CODE
 * @property string|null $BOARD
 * @property float|null $ADM_FEE
 * @property float|null $LATE_FEE
 * @property float|null $TOC_FEE
 * @property float|null $TOT_FEE
 * @property string|null $DRAFT_NO
 * @property string|null $DRAFT_DATE
 * @property string|null $BNK_NAME
 * @property string|null $ISSUE_BANK
 * @property string|null $MODE_PAY
 * @property string|null $APPL_STAT
 * @property string|null $CONF_DATE
 * @property string|null $APL_STAT
 * @property string|null $RE_ADM
 * @property string|null $OLD_ROLL
 * @property string|null $YR_EXAM
 * @property string|null $BOARD_TOC
 * @property string|null $OLSUB1
 * @property string|null $OLMR11
 * @property string|null $OLMR31
 * @property string|null $OLTOT1
 * @property string|null $OLRES1
 * @property string|null $OLSUB2
 * @property string|null $OLMR12
 * @property string|null $OLMR32
 * @property string|null $OLTOT2
 * @property string|null $OLRES2
 * @property string|null $OLSUB3
 * @property string|null $OLMR13
 * @property string|null $OLMR33
 * @property string|null $OLTOT3
 * @property string|null $OLRES3
 * @property string|null $OLSUB4
 * @property string|null $OLMR14
 * @property string|null $OLMR34
 * @property string|null $OLTOT4
 * @property string|null $OLRES4
 * @property string|null $TOT_RES
 * @property string|null $STRM
 * @property int|null $YEAR
 * @property string|null $ExamValidUpto
 * @property string|null $ODESValidUpto
 * @property string|null $PREX
 * @property int|null $is_tma_student
 * @property int|null $is_register
 *
 * @property ListType $disability
 * @property ListType $disadvantagedGroup
 * @property ExistingStudentSubjectTmaLog[] $existingStudentSubjectTmaLogs
 * @property ExistingStudentSubject[] $existingStudentSubjects
 * @property ListType $socialClass
 * @property Subject[] $subjectCodes
 */
class ExistingStudent extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'existing_student';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['DTCODE', 'STCODE', 'social_class_id', 'disability_id', 'disadvantaged_group_id', 'is_exserviceman', 'YEAR', 'is_tma_student', 'is_register'], 'integer'],
            [['PIN', 'SEX', 'ORPHAN', 'BACK_CLASS', 'COURSE', 'MEDIUM', 'M_TONGUE', 'NATIONAL', 'RELIGION', 'EDU_QUA', 'EDU_QUA_F', 'EDU_QUA_M', 'CTY_VILL', 'GEO_GRA', 'EMP', 'EXTRA_CU', 'INCOME', 'YR_PASS_X', 'ADM_FEE', 'LATE_FEE', 'TOC_FEE', 'TOT_FEE'], 'number'],
            [['BDATE', 'DRAFT_DATE', 'CONF_DATE'], 'safe'],
            [['REGION', 'BOARD_TOC'], 'string', 'max' => 5],
            [['AADHAAR', 'FNAME', 'MNAME', 'GNAME', 'ADD1', 'ADD2', 'ADD3', 'ADD4', 'STATE'], 'string', 'max' => 30],
            [['AI_NO1', 'AI_NO2', 'AI_NO3', 'AINO_N', 'ExamValidUpto', 'ODESValidUpto', 'PREX'], 'string', 'max' => 6],
            [['ENROL'], 'string', 'max' => 11],
            [['ENROL_N', 'ROLLNO'], 'string', 'max' => 12],
            [['NAME'], 'string', 'max' => 40],
            [['DISTT', 'ISSUE_BANK', 'APPL_STAT', 'APL_STAT'], 'string', 'max' => 50],
            [['E_MAIL'], 'string', 'max' => 35],
            [['TELE', 'OLD_ROLL'], 'string', 'max' => 10],
            [['MOBILE', 'MODE_PAY'], 'string', 'max' => 15],
            [['SUBJECT1', 'SUBJECT2', 'SUBJECT3', 'SUBJECT4', 'SUBJECT5', 'ADDSUB1', 'ADDSUB2', 'OLSUB1', 'OLMR11', 'OLMR31', 'OLTOT1', 'OLSUB2', 'OLMR12', 'OLMR32', 'OLTOT2', 'OLSUB3', 'OLMR13', 'OLMR33', 'OLTOT3', 'OLSUB4', 'OLMR14', 'OLMR34', 'OLTOT4'], 'string', 'max' => 3],
            [['EXT_STAT_1', 'EXT_STAT_2', 'EXT_STAT_3', 'EXT_STAT_4', 'EXT_STAT_5', 'EXT_STAT_6', 'EXT_STAT_7', 'TOT_RES'], 'string', 'max' => 2],
            [['BOARD_CODE', 'YR_EXAM', 'STRM'], 'string', 'max' => 4],
            [['BOARD', 'DRAFT_NO'], 'string', 'max' => 20],
            [['BNK_NAME'], 'string', 'max' => 60],
            [['RE_ADM', 'OLRES1', 'OLRES2', 'OLRES3', 'OLRES4'], 'string', 'max' => 1],
            [['ENROL_N'], 'unique'],
            [['social_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['social_class_id' => 'id']],
            [['disability_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disability_id' => 'id']],
            [['disadvantaged_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disadvantaged_group_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'REGION' => 'Region',
            'AADHAAR' => 'Aadhaar',
            'AI_NO1' => 'Ai  No1',
            'AI_NO2' => 'Ai  No2',
            'AI_NO3' => 'Ai  No3',
            'AINO_N' => 'Aino  N',
            'ENROL' => 'Enrol',
            'ENROL_N' => 'Enrol  N',
            'NAME' => 'Name',
            'FNAME' => 'Fname',
            'MNAME' => 'Mname',
            'GNAME' => 'Gname',
            'ADD1' => 'Add1',
            'ADD2' => 'Add2',
            'ADD3' => 'Add3',
            'ADD4' => 'Add4',
            'DISTT' => 'Distt',
            'STATE' => 'State',
            'DTCODE' => 'Dtcode',
            'STCODE' => 'Stcode',
            'PIN' => 'Pin',
            'E_MAIL' => 'E  Mail',
            'BDATE' => 'Bdate',
            'TELE' => 'Tele',
            'MOBILE' => 'Mobile',
            'SEX' => 'Sex',
            'social_class_id' => 'Social Class ID',
            'disability_id' => 'Disability ID',
            'disadvantaged_group_id' => 'Disadvantaged Group ID',
            'is_exserviceman' => 'Is Exserviceman',
            'ORPHAN' => 'Orphan',
            'BACK_CLASS' => 'Back  Class',
            'COURSE' => 'Course',
            'MEDIUM' => 'Medium',
            'M_TONGUE' => 'M  Tongue',
            'NATIONAL' => 'National',
            'RELIGION' => 'Religion',
            'EDU_QUA' => 'Edu  Qua',
            'EDU_QUA_F' => 'Edu  Qua  F',
            'EDU_QUA_M' => 'Edu  Qua  M',
            'CTY_VILL' => 'Cty  Vill',
            'GEO_GRA' => 'Geo  Gra',
            'EMP' => 'Emp',
            'EXTRA_CU' => 'Extra  Cu',
            'INCOME' => 'Income',
            'SUBJECT1' => 'Subject1',
            'EXT_STAT_1' => 'Ext  Stat 1',
            'SUBJECT2' => 'Subject2',
            'EXT_STAT_2' => 'Ext  Stat 2',
            'SUBJECT3' => 'Subject3',
            'EXT_STAT_3' => 'Ext  Stat 3',
            'SUBJECT4' => 'Subject4',
            'EXT_STAT_4' => 'Ext  Stat 4',
            'SUBJECT5' => 'Subject5',
            'EXT_STAT_5' => 'Ext  Stat 5',
            'ADDSUB1' => 'Addsub1',
            'EXT_STAT_6' => 'Ext  Stat 6',
            'ADDSUB2' => 'Addsub2',
            'EXT_STAT_7' => 'Ext  Stat 7',
            'YR_PASS_X' => 'Yr  Pass  X',
            'ROLLNO' => 'Rollno',
            'BOARD_CODE' => 'Board  Code',
            'BOARD' => 'Board',
            'ADM_FEE' => 'Adm  Fee',
            'LATE_FEE' => 'Late  Fee',
            'TOC_FEE' => 'Toc  Fee',
            'TOT_FEE' => 'Tot  Fee',
            'DRAFT_NO' => 'Draft  No',
            'DRAFT_DATE' => 'Draft  Date',
            'BNK_NAME' => 'Bnk  Name',
            'ISSUE_BANK' => 'Issue  Bank',
            'MODE_PAY' => 'Mode  Pay',
            'APPL_STAT' => 'Appl  Stat',
            'CONF_DATE' => 'Conf  Date',
            'APL_STAT' => 'Apl  Stat',
            'RE_ADM' => 'Re  Adm',
            'OLD_ROLL' => 'Old  Roll',
            'YR_EXAM' => 'Yr  Exam',
            'BOARD_TOC' => 'Board  Toc',
            'OLSUB1' => 'Olsub1',
            'OLMR11' => 'Olmr11',
            'OLMR31' => 'Olmr31',
            'OLTOT1' => 'Oltot1',
            'OLRES1' => 'Olres1',
            'OLSUB2' => 'Olsub2',
            'OLMR12' => 'Olmr12',
            'OLMR32' => 'Olmr32',
            'OLTOT2' => 'Oltot2',
            'OLRES2' => 'Olres2',
            'OLSUB3' => 'Olsub3',
            'OLMR13' => 'Olmr13',
            'OLMR33' => 'Olmr33',
            'OLTOT3' => 'Oltot3',
            'OLRES3' => 'Olres3',
            'OLSUB4' => 'Olsub4',
            'OLMR14' => 'Olmr14',
            'OLMR34' => 'Olmr34',
            'OLTOT4' => 'Oltot4',
            'OLRES4' => 'Olres4',
            'TOT_RES' => 'Tot  Res',
            'STRM' => 'Strm',
            'YEAR' => 'Year',
            'ExamValidUpto' => 'Exam Valid Upto',
            'ODESValidUpto' => 'Odes Valid Upto',
            'PREX' => 'Prex',
            'is_tma_student' => 'Is Tma Student',
            'is_register' => 'Is Register',
        ];
    }

    /**
     * Gets query for [[Disability]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisability()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disability_id']);
    }

    /**
     * Gets query for [[DisadvantagedGroup]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisadvantagedGroup()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disadvantaged_group_id']);
    }

    /**
     * Gets query for [[ExistingStudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjectTmaLogs()
    {
        return $this->hasMany(ExistingStudentSubjectTmaLog::className(), ['existing_student_id' => 'id']);
    }

    /**
     * Gets query for [[ExistingStudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjects()
    {
        return $this->hasMany(ExistingStudentSubject::className(), ['existing_student_id' => 'id']);
    }

    /**
     * Gets query for [[SocialClass]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSocialClass()
    {
        return $this->hasOne(ListType::className(), ['id' => 'social_class_id']);
    }

    /**
     * Gets query for [[SubjectCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('existing_student_subject', ['existing_student_id' => 'id']);
    }
}
