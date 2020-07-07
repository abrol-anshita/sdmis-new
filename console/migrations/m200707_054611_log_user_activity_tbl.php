<?php

use yii\db\Migration;

/**
 * Class m200707_054611_log_user_activity_tbl
 */
class m200707_054611_log_user_activity_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `log_user_activity` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `guid` VARCHAR(36) DEFAULT NULL,
            `user_id` INT(11) DEFAULT NULL,
            `student_id` INT(11) DEFAULT NULL,
            `type` VARCHAR(100) DEFAULT NULL,
            `status` TINYINT(1) DEFAULT NULL,
            `created_on` INT(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `guid` (`guid`),
            KEY `log_activity_user_id` (`user_id`),
            KEY `log_activity_user_study_center_id` (`student_id`),
            CONSTRAINT `log_activity_student_id` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
            CONSTRAINT `log_activity_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
          ) ENGINE=INNODB AUTO_INCREMENT=1247 DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200707_054611_log_user_activity_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200707_054611_log_user_activity_tbl cannot be reverted.\n";

        return false;
    }
    */
}
