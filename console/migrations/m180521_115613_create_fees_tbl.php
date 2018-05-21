<?php

use yii\db\Migration;

/**
 * Class m180521_115613_create_fees_tbl
 */
class m180521_115613_create_fees_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `fees` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `guid` varchar(40) NOT NULL,
            `session_id` int(11) NOT NULL,
            `stream_code` tinyint(1) NOT NULL,
            `course_code` smallint(10) NOT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
            `created_on` int(11) NOT NULL,
            `created_by` int(11) NOT NULL,
            `modified_on` int(11) NOT NULL,
            `modified_by` int(11) NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `guid_UNIQUE` (`guid`),
            UNIQUE KEY `fees_session_id_stream_id_course_id` (`session_id`,`stream_code`,`course_code`),
            KEY `fees_stream_code` (`stream_code`),
            KEY `fees_course_code` (`course_code`),
            CONSTRAINT `fees_course_code` FOREIGN KEY (`course_code`) REFERENCES `course` (`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `fees_session_id` FOREIGN KEY (`session_id`) REFERENCES `registration_session` (`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `fees_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream` (`code`) ON UPDATE NO ACTION ON DELETE RESTRICT
          ) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_115613_create_fees_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_115613_create_fees_tbl cannot be reverted.\n";

        return false;
    }
    */
}
