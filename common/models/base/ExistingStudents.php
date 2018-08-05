<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "existing_students".
 *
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
 * @property string $DTCODE
 * @property string $STCODE
 * @property double $PIN
 * @property string $E_MAIL
 * @property string $BDATE
 * @property string $TELE
 * @property string $MOBILE
 * @property double $SEX
 * @property double $CATEGORY_A
 * @property double $CATEGORY_B
 * @property double $CATEGORY_C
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
 */
class ExistingStudents extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'existing_students';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['PIN', 'SEX', 'CATEGORY_A', 'CATEGORY_B', 'CATEGORY_C', 'ORPHAN', 'BACK_CLASS', 'COURSE', 'MEDIUM', 'M_TONGUE', 'NATIONAL', 'RELIGION', 'EDU_QUA', 'EDU_QUA_F', 'EDU_QUA_M', 'CTY_VILL', 'GEO_GRA', 'EMP', 'EXTRA_CU', 'INCOME', 'YR_PASS_X', 'ADM_FEE', 'LATE_FEE', 'TOC_FEE', 'TOT_FEE'], 'number'],
            [['BDATE', 'DRAFT_DATE', 'CONF_DATE'], 'safe'],
            [['REGION', 'BOARD_TOC'], 'string', 'max' => 15],
            [['AADHAAR', 'FNAME', 'MNAME', 'GNAME', 'ADD1', 'ADD2', 'ADD3', 'ADD4', 'DISTT', 'STATE'], 'string', 'max' => 90],
            [['AI_NO1', 'AI_NO2', 'AI_NO3', 'AINO_N', 'ExamValidUpto', 'ODESValidUpto', 'PREX'], 'string', 'max' => 18],
            [['ENROL'], 'string', 'max' => 33],
            [['ENROL_N', 'ROLLNO'], 'string', 'max' => 36],
            [['NAME'], 'string', 'max' => 120],
            [['DTCODE', 'STCODE', 'EXT_STAT_1', 'EXT_STAT_2', 'EXT_STAT_3', 'EXT_STAT_4', 'EXT_STAT_5', 'EXT_STAT_6', 'EXT_STAT_7', 'TOT_RES'], 'string', 'max' => 6],
            [['E_MAIL'], 'string', 'max' => 105],
            [['TELE', 'OLD_ROLL'], 'string', 'max' => 30],
            [['MOBILE', 'MODE_PAY'], 'string', 'max' => 45],
            [['SUBJECT1', 'SUBJECT2', 'SUBJECT3', 'SUBJECT4', 'SUBJECT5', 'ADDSUB1', 'ADDSUB2', 'OLSUB1', 'OLMR11', 'OLMR31', 'OLTOT1', 'OLSUB2', 'OLMR12', 'OLMR32', 'OLTOT2', 'OLSUB3', 'OLMR13', 'OLMR33', 'OLTOT3', 'OLSUB4', 'OLMR14', 'OLMR34', 'OLTOT4'], 'string', 'max' => 9],
            [['BOARD_CODE', 'YR_EXAM', 'STRM', 'YEAR'], 'string', 'max' => 12],
            [['BOARD', 'DRAFT_NO'], 'string', 'max' => 60],
            [['BNK_NAME'], 'string', 'max' => 180],
            [['ISSUE_BANK', 'APPL_STAT', 'APL_STAT'], 'string', 'max' => 150],
            [['RE_ADM', 'OLRES1', 'OLRES2', 'OLRES3', 'OLRES4'], 'string', 'max' => 3],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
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
            'CATEGORY_A' => 'Category  A',
            'CATEGORY_B' => 'Category  B',
            'CATEGORY_C' => 'Category  C',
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
            'ODESValidUpto' => 'Odesvalid Upto',
            'PREX' => 'Prex',
        ];
    }
}
