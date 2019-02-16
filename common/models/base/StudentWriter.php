<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_writer".
 *
 * @property int $id
 * @property int $student_id
 * @property int $student_eservice_id
 * @property int $stream_code
 * @property int $academic_year_code
 * @property int $block_code
 * @property string $name
 * @property string $father_name
 * @property string $mother_name
 * @property string $date_of_birth
 * @property int $academic_qualification
 * @property int $gender
 * @property int $photo
 * @property int $aadhar_document
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property Media $aadharDocument
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Media $photo0
 * @property Stream $streamCode
 * @property StudentEservice $studentEservice
 * @property Student $student
 */
class StudentWriter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_writer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'student_eservice_id', 'stream_code', 'academic_year_code', 'block_code'], 'required'],
            [['student_id', 'student_eservice_id', 'stream_code', 'academic_year_code', 'block_code', 'academic_qualification', 'gender', 'photo', 'aadhar_document', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['date_of_birth'], 'safe'],
            [['name', 'father_name', 'mother_name'], 'string', 'max' => 255],
            [['aadhar_document'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['aadhar_document' => 'id']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['photo'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['photo' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
            [['student_eservice_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentEservice::className(), 'targetAttribute' => ['student_eservice_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'student_id' => 'Student ID',
            'student_eservice_id' => 'Student Eservice ID',
            'stream_code' => 'Stream Code',
            'academic_year_code' => 'Academic Year Code',
            'block_code' => 'Block Code',
            'name' => 'Name',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'date_of_birth' => 'Date Of Birth',
            'academic_qualification' => 'Academic Qualification',
            'gender' => 'Gender',
            'photo' => 'Photo',
            'aadhar_document' => 'Aadhar Document',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAadharDocument()
    {
        return $this->hasOne(Media::className(), ['id' => 'aadhar_document']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPhoto0()
    {
        return $this->hasOne(Media::className(), ['id' => 'photo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservice()
    {
        return $this->hasOne(StudentEservice::className(), ['id' => 'student_eservice_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
