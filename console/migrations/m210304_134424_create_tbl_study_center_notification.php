<?php

use yii\db\Migration;

/**
 * Class m210304_134424_create_tbl_study_center_notification
 */
class m210304_134424_create_tbl_study_center_notification extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `study_center_notification` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `study_center_id` int(11) NOT NULL,
            `type` tinyint(1) NOT NULL DEFAULT '0',
            `message` text,
            `created_by` int(11) DEFAULT NULL,
            `created_on` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `study_center_notification_study_center_id` (`study_center_id`),
            KEY `study_center_notification_created_by` (`created_by`),
            CONSTRAINT `study_center_notification_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `study_center_notification_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210304_134424_create_tbl_study_center_notification cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210304_134424_create_tbl_study_center_notification cannot be reverted.\n";

        return false;
    }
    */
}
