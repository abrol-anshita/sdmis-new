<?php

use yii\db\Migration;

/**
 * Class m180810_111224_create_deleleted_paid_student_tbl
 */
class m180810_111224_create_deleleted_paid_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `deleted_paid_student` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `reference_no` varchar(12) DEFAULT NULL,
                `name` varchar(225) DEFAULT NULL,
                `email` varchar(225) DEFAULT NULL,
                `mobile_no` varchar(10) DEFAULT NULL,
                `stream_code` tinyint(1) DEFAULT NULL,
                `block_code` smallint(6) DEFAULT NULL,
                `course_code` smallint(6) DEFAULT NULL,
                `data` blob,
                PRIMARY KEY (`id`)
              ) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1
              ")->execute();
        
        $this->db->createCommand('ALTER TABLE `deleted_paid_student`   
            ADD COLUMN `created_on` INT NULL AFTER `data`,
            ADD COLUMN `created_by` INT NULL AFTER `created_on`;')->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180810_111224_create_deleleted_paid_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180810_111224_create_deleleted_paid_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
