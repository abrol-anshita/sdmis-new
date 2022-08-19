<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "dashboard_notification".
 *
 * @property int $id
 * @property string $guid
 * @property int $category_id
 * @property int $type
 * @property string $title
 * @property int|null $media_id
 * @property string|null $external_link
 * @property string $start_date
 * @property string $end_date
 * @property int $is_active
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property ListType $category
 * @property User $createdBy
 * @property DashboardNotificationDetail[] $dashboardNotificationDetails
 * @property DashboardNotificationLog[] $dashboardNotificationLogs
 * @property Media $media
 */
class DashboardNotification extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dashboard_notification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'category_id', 'title', 'start_date', 'end_date'], 'required'],
            [['category_id', 'type', 'media_id', 'is_active', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['guid'], 'string', 'max' => 36],
            [['title', 'external_link'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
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
            'category_id' => 'Category ID',
            'type' => 'Type',
            'title' => 'Title',
            'media_id' => 'Media ID',
            'external_link' => 'External Link',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'is_active' => 'Is Active',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(ListType::className(), ['id' => 'category_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[DashboardNotificationDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDashboardNotificationDetails()
    {
        return $this->hasMany(DashboardNotificationDetail::className(), ['notification_id' => 'id']);
    }

    /**
     * Gets query for [[DashboardNotificationLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDashboardNotificationLogs()
    {
        return $this->hasMany(DashboardNotificationLog::className(), ['notification_id' => 'id']);
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }
}
