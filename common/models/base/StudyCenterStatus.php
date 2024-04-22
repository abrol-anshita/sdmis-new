<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_status".
 *
 * @property int $id
 * @property string $guid
 * @property int $study_center_id
 * @property int $status
 * @property int $status_reason_id
 * @property int|null $media_id
 * @property string|null $comments
 * @property int|null $is_approved
 * @property int $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property User $createdBy
 * @property Media $media
 * @property User $modifiedBy
 * @property ListType $statusReason
 * @property StudyCenter $studyCenter
 */
class StudyCenterStatus extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'study_center_id', 'status', 'status_reason_id', 'created_by'], 'required'],
            [['study_center_id', 'status', 'status_reason_id', 'media_id', 'is_approved', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['comments'], 'string', 'max' => 1000],
            [['guid'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::class, 'targetAttribute' => ['media_id' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
            [['status_reason_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['status_reason_id' => 'id']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::class, 'targetAttribute' => ['study_center_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'study_center_id' => 'Study Center ID',
            'status' => 'Status',
            'status_reason_id' => 'Status Reason ID',
            'media_id' => 'Media ID',
            'comments' => 'Comments',
            'is_approved' => 'Is Approved',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::class, ['id' => 'media_id']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[StatusReason]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatusReason()
    {
        return $this->hasOne(ListType::class, ['id' => 'status_reason_id']);
    }

    /**
     * Gets query for [[StudyCenter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::class, ['id' => 'study_center_id']);
    }
}
