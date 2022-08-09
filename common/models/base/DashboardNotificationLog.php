<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "dashboard_notification_log".
 *
 * @property int $id
 * @property int $notification_id
 * @property int $reference_type
 * @property int $reference_id
 * @property int|null $is_viewed
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property DashboardNotification $notification
 */
class DashboardNotificationLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dashboard_notification_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['notification_id', 'reference_id'], 'required'],
            [['notification_id', 'reference_type', 'reference_id', 'is_viewed', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['notification_id'], 'exist', 'skipOnError' => true, 'targetClass' => DashboardNotification::className(), 'targetAttribute' => ['notification_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'notification_id' => 'Notification ID',
            'reference_type' => 'Reference Type',
            'reference_id' => 'Reference ID',
            'is_viewed' => 'Is Viewed',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[Notification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotification()
    {
        return $this->hasOne(DashboardNotification::className(), ['id' => 'notification_id']);
    }
}
