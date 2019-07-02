<?php

use yii\db\Migration;

/**
 * Class m190401_072958_study_center_log
 */
class m190401_072958_study_center_log extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("CREATE TABLE `study_center_log` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `study_center_id` int(11) NOT NULL,
                `comments` varchar(1000) DEFAULT NULL,
                `status` tinyint(1) DEFAULT NULL,
                `created_by` int(11) NOT NULL,
                `created_on` int(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `study_center_log_idx` (`study_center_id`),
                KEY `study_center_log_created_by_idx` (`created_by`),
                CONSTRAINT `study_center_log_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
                CONSTRAINT `study_center_log_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center` (`id`) ON UPDATE NO ACTION
              ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;")
        ->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190401_072958_study_center_log cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190401_072958_study_center_log cannot be reverted.\n";

        return false;
    }
    */
}
