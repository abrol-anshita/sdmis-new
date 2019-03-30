<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_sub_exam_center".
 *
 * @property int $id
 * @property string $code
 * @property string $guid
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 * @property int $public_exam_center_id
 *
 * @property PublicExamCenterAttendanceSummary[] $publicExamCenterAttendanceSummaries
 * @property User $createdBy
 * @property User $modifiedBy
 * @property PublicExamCenter $publicExamCenter
 */
class PublicSubExamCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_sub_exam_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid'], 'required'],
            [['modified_by', 'created_by', 'modified_on', 'created_on', 'public_exam_center_id'], 'integer'],
            [['code'], 'string', 'max' => 6],
            [['guid'], 'string', 'max' => 40],
            [['guid'], 'unique'],
            [['code', 'public_exam_center_id'], 'unique', 'targetAttribute' => ['code', 'public_exam_center_id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['public_exam_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamCenter::className(), 'targetAttribute' => ['public_exam_center_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
            'public_exam_center_id' => Yii::t('app', 'Public Exam Center ID'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::className(), ['public_sub_exam_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenter()
    {
        return $this->hasOne(PublicExamCenter::className(), ['id' => 'public_exam_center_id']);
    }
}
