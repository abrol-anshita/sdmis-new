<?php

use yii\db\Migration;

/**
 * Class m180521_060938_alter_course_group_tbl
 */
class m180521_060938_alter_course_group_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject`  
            DROP FOREIGN KEY `course_group_subject_course_group_id`;")->execute();
        
        $this->db->createCommand("DROP TABLE `course_group`;")->execute();
        
        $this->db->createCommand("CREATE TABLE `course_group` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `guid` varchar(40) NOT NULL,
            `parent_id` int(11) DEFAULT NULL,
            `name` varchar(100) NOT NULL,
            `course_id` int(11) DEFAULT NULL,
            `max_limit` int(2) DEFAULT NULL,
            `is_active` tinyint(1) DEFAULT NULL,
            `is_deleted` tinyint(1) DEFAULT '0',
            `created_on` int(11) DEFAULT NULL,
            `created_by` int(11) DEFAULT NULL,
            `modified_on` int(11) DEFAULT NULL,
            `modified_by` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `course_group_guid` (`guid`),
            KEY `course_group_created_by` (`created_by`),
            KEY `course_group_modified_by` (`modified_by`),
            KEY `course_group_parent_id` (`parent_id`),
            KEY `course_group_course_id` (`course_id`),
            CONSTRAINT `course_group_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE NO ACTION,
            CONSTRAINT `course_group_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE NO ACTION
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_060938_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_060938_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }
    */
}
