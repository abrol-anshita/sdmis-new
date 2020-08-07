<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "existing_student".
 *
 * @property int $id
 * @property string $REGION
 * @property string $AADHAAR
 * @property string $AI_NO1
 * @property string $AI_NO2
 * @property string $AI_NO3
 * @property string $AINO_N
 * @property string $ENROL
 * @property string $ENROL_N
 * @property string $NAME
 * @property string $FNAME
 * @property string $MNAME
 * @property string $GNAME
 * @property string $ADD1
 * @property string $ADD2
 * @property string $ADD3
 * @property string $ADD4
 * @property string $DISTT
 * @property string $STATE
 * @property int $DTCODE
 * @property int $STCODE
 * @property double $PIN
 * @property string $E_MAIL
 * @property string $BDATE
 * @property string $TELE
 * @property string $MOBILE
 * @property double $SEX
 * @property int $social_class_id
 * @property int $disability_id
 * @property int $disadvantaged_group_id
 * @property int $is_exserviceman
 * @property double $ORPHAN
 * @property double $BACK_CLASS
 * @property double $COURSE
 * @property double $MEDIUM
 * @property double $M_TONGUE
 * @property double $NATIONAL
 * @property double $RELIGION
 * @property double $EDU_QUA
 * @property double $EDU_QUA_F
 * @property double $EDU_QUA_M
 * @property double $CTY_VILL
 * @property double $GEO_GRA
 * @property double $EMP
 * @property double $EXTRA_CU
 * @property double $INCOME
 * @property string $SUBJECT1
 * @property string $EXT_STAT_1
 * @property string $SUBJECT2
 * @property string $EXT_STAT_2
 * @property string $SUBJECT3
 * @property string $EXT_STAT_3
 * @property string $SUBJECT4
 * @property string $EXT_STAT_4
 * @property string $SUBJECT5
 * @property string $EXT_STAT_5
 * @property string $ADDSUB1
 * @property string $EXT_STAT_6
 * @property string $ADDSUB2
 * @property string $EXT_STAT_7
 * @property double $YR_PASS_X
 * @property string $ROLLNO
 * @property string $BOARD_CODE
 * @property string $BOARD
 * @property double $ADM_FEE
 * @property double $LATE_FEE
 * @property double $TOC_FEE
 * @property double $TOT_FEE
 * @property string $DRAFT_NO
 * @property string $DRAFT_DATE
 * @property string $BNK_NAME
 * @property string $ISSUE_BANK
 * @property string $MODE_PAY
 * @property string $APPL_STAT
 * @property string $CONF_DATE
 * @property string $APL_STAT
 * @property string $RE_ADM
 * @property string $OLD_ROLL
 * @property string $YR_EXAM
 * @property string $BOARD_TOC
 * @property string $OLSUB1
 * @property string $OLMR11
 * @property string $OLMR31
 * @property string $OLTOT1
 * @property string $OLRES1
 * @property string $OLSUB2
 * @property string $OLMR12
 * @property string $OLMR32
 * @property string $OLTOT2
 * @property string $OLRES2
 * @property string $OLSUB3
 * @property string $OLMR13
 * @property string $OLMR33
 * @property string $OLTOT3
 * @property string $OLRES3
 * @property string $OLSUB4
 * @property string $OLMR14
 * @property string $OLMR34
 * @property string $OLTOT4
 * @property string $OLRES4
 * @property string $TOT_RES
 * @property string $STRM
 * @property string $YEAR
 * @property string $ExamValidUpto
 * @property string $ODESValidUpto
 * @property string $PREX
 * @property int $is_tma_student
 *
 * @property ListType $socialClass
 * @property ListType $disability
 * @property ListType $disadvantagedGroup
 * @property ExistingStudentSubject[] $existingStudentSubjects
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
            [['DTCODE', 'STCODE', 'social_class_id', 'disability_id', 'disadvantaged_group_id', 'is_exserviceman', 'is_tma_student'], 'integer'],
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
            [['BOARD_CODE', 'YR_EXAM', 'STRM', 'YEAR'], 'string', 'max' => 4],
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
            'id' => Yii::t('app', 'ID'),
            'REGION' => Yii::t('app', 'Region'),
            'AADHAAR' => Yii::t('app', 'Aadhaar'),
            'AI_NO1' => Yii::t('app', 'Ai No1'),
            'AI_NO2' => Yii::t('app', 'Ai No2'),
            'AI_NO3' => Yii::t('app', 'Ai No3'),
            'AINO_N' => Yii::t('app', 'Aino N'),
            'ENROL' => Yii::t('app', 'Enrol'),
            'ENROL_N' => Yii::t('app', 'Enrol N'),
            'NAME' => Yii::t('app', 'Name'),
            'FNAME' => Yii::t('app', 'Fname'),
            'MNAME' => Yii::t('app', 'Mname'),
            'GNAME' => Yii::t('app', 'Gname'),
            'ADD1' => Yii::t('app', 'Add1'),
            'ADD2' => Yii::t('app', 'Add2'),
            'ADD3' => Yii::t('app', 'Add3'),
            'ADD4' => Yii::t('app', 'Add4'),
            'DISTT' => Yii::t('app', 'Distt'),
            'STATE' => Yii::t('app', 'State'),
            'DTCODE' => Yii::t('app', 'Dtcode'),
            'STCODE' => Yii::t('app', 'Stcode'),
            'PIN' => Yii::t('app', 'Pin'),
            'E_MAIL' => Yii::t('app', 'E Mail'),
            'BDATE' => Yii::t('app', 'Bdate'),
            'TELE' => Yii::t('app', 'Tele'),
            'MOBILE' => Yii::t('app', 'Mobile'),
            'SEX' => Yii::t('app', 'Sex'),
            'social_class_id' => Yii::t('app', 'Social Class ID'),
            'disability_id' => Yii::t('app', 'Disability ID'),
            'disadvantaged_group_id' => Yii::t('app', 'Disadvantaged Group ID'),
            'is_exserviceman' => Yii::t('app', 'Is Exserviceman'),
            'ORPHAN' => Yii::t('app', 'Orphan'),
            'BACK_CLASS' => Yii::t('app', 'Back Class'),
            'COURSE' => Yii::t('app', 'Course'),
            'MEDIUM' => Yii::t('app', 'Medium'),
            'M_TONGUE' => Yii::t('app', 'M Tongue'),
            'NATIONAL' => Yii::t('app', 'National'),
            'RELIGION' => Yii::t('app', 'Religion'),
            'EDU_QUA' => Yii::t('app', 'Edu Qua'),
            'EDU_QUA_F' => Yii::t('app', 'Edu Qua F'),
            'EDU_QUA_M' => Yii::t('app', 'Edu Qua M'),
            'CTY_VILL' => Yii::t('app', 'Cty Vill'),
            'GEO_GRA' => Yii::t('app', 'Geo Gra'),
            'EMP' => Yii::t('app', 'Emp'),
            'EXTRA_CU' => Yii::t('app', 'Extra Cu'),
            'INCOME' => Yii::t('app', 'Income'),
            'SUBJECT1' => Yii::t('app', 'Subject1'),
            'EXT_STAT_1' => Yii::t('app', 'Ext Stat 1'),
            'SUBJECT2' => Yii::t('app', 'Subject2'),
            'EXT_STAT_2' => Yii::t('app', 'Ext Stat 2'),
            'SUBJECT3' => Yii::t('app', 'Subject3'),
            'EXT_STAT_3' => Yii::t('app', 'Ext Stat 3'),
            'SUBJECT4' => Yii::t('app', 'Subject4'),
            'EXT_STAT_4' => Yii::t('app', 'Ext Stat 4'),
            'SUBJECT5' => Yii::t('app', 'Subject5'),
            'EXT_STAT_5' => Yii::t('app', 'Ext Stat 5'),
            'ADDSUB1' => Yii::t('app', 'Addsub1'),
            'EXT_STAT_6' => Yii::t('app', 'Ext Stat 6'),
            'ADDSUB2' => Yii::t('app', 'Addsub2'),
            'EXT_STAT_7' => Yii::t('app', 'Ext Stat 7'),
            'YR_PASS_X' => Yii::t('app', 'Yr Pass X'),
            'ROLLNO' => Yii::t('app', 'Rollno'),
            'BOARD_CODE' => Yii::t('app', 'Board Code'),
            'BOARD' => Yii::t('app', 'Board'),
            'ADM_FEE' => Yii::t('app', 'Adm Fee'),
            'LATE_FEE' => Yii::t('app', 'Late Fee'),
            'TOC_FEE' => Yii::t('app', 'Toc Fee'),
            'TOT_FEE' => Yii::t('app', 'Tot Fee'),
            'DRAFT_NO' => Yii::t('app', 'Draft No'),
            'DRAFT_DATE' => Yii::t('app', 'Draft Date'),
            'BNK_NAME' => Yii::t('app', 'Bnk Name'),
            'ISSUE_BANK' => Yii::t('app', 'Issue Bank'),
            'MODE_PAY' => Yii::t('app', 'Mode Pay'),
            'APPL_STAT' => Yii::t('app', 'Appl Stat'),
            'CONF_DATE' => Yii::t('app', 'Conf Date'),
            'APL_STAT' => Yii::t('app', 'Apl Stat'),
            'RE_ADM' => Yii::t('app', 'Re Adm'),
            'OLD_ROLL' => Yii::t('app', 'Old Roll'),
            'YR_EXAM' => Yii::t('app', 'Yr Exam'),
            'BOARD_TOC' => Yii::t('app', 'Board Toc'),
            'OLSUB1' => Yii::t('app', 'Olsub1'),
            'OLMR11' => Yii::t('app', 'Olmr11'),
            'OLMR31' => Yii::t('app', 'Olmr31'),
            'OLTOT1' => Yii::t('app', 'Oltot1'),
            'OLRES1' => Yii::t('app', 'Olres1'),
            'OLSUB2' => Yii::t('app', 'Olsub2'),
            'OLMR12' => Yii::t('app', 'Olmr12'),
            'OLMR32' => Yii::t('app', 'Olmr32'),
            'OLTOT2' => Yii::t('app', 'Oltot2'),
            'OLRES2' => Yii::t('app', 'Olres2'),
            'OLSUB3' => Yii::t('app', 'Olsub3'),
            'OLMR13' => Yii::t('app', 'Olmr13'),
            'OLMR33' => Yii::t('app', 'Olmr33'),
            'OLTOT3' => Yii::t('app', 'Oltot3'),
            'OLRES3' => Yii::t('app', 'Olres3'),
            'OLSUB4' => Yii::t('app', 'Olsub4'),
            'OLMR14' => Yii::t('app', 'Olmr14'),
            'OLMR34' => Yii::t('app', 'Olmr34'),
            'OLTOT4' => Yii::t('app', 'Oltot4'),
            'OLRES4' => Yii::t('app', 'Olres4'),
            'TOT_RES' => Yii::t('app', 'Tot Res'),
            'STRM' => Yii::t('app', 'Strm'),
            'YEAR' => Yii::t('app', 'Year'),
            'ExamValidUpto' => Yii::t('app', 'Exam Valid Upto'),
            'ODESValidUpto' => Yii::t('app', 'Odes Valid Upto'),
            'PREX' => Yii::t('app', 'Prex'),
            'is_tma_student' => Yii::t('app', 'Is Tma Student'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSocialClass()
    {
        return $this->hasOne(ListType::className(), ['id' => 'social_class_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDisability()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disability_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDisadvantagedGroup()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disadvantaged_group_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjects()
    {
        return $this->hasMany(ExistingStudentSubject::className(), ['existing_student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('existing_student_subject', ['existing_student_id' => 'id']);
    }
}
