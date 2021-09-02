<?php

use yii\db\Migration;

/**
 * Class m210901_084540_create_tbl_exam_centre_practical_centre
 */
class m210901_084540_create_tbl_exam_centre_practical_centre extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `exam_centre_practical_centre` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `exam_centre_code` INT(11) NOT NULL,
            `practical_exam_centre_code` INT(11) NOT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT '1',
            `is_deleted` TINYINT(1) NOT NULL DEFAULT '0', 
            `created_by` INT(11) DEFAULT NULL,
            `created_on` INT(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            CONSTRAINT `exam_centre_practical_centre_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`),
            CONSTRAINT `exam_centre_practical_centre_exam_centre_code` FOREIGN KEY (`exam_centre_code`) REFERENCES `exam_center` (`code`),
            CONSTRAINT `exam_centre_practical_centre_practical_exam_centre_code` FOREIGN KEY (`practical_exam_centre_code`) REFERENCES `exam_centre_practical` (`code`)
          ) ENGINE=INNODB DEFAULT CHARSET=latin1")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210901_084540_create_tbl_exam_centre_practical_centre cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210901_084540_create_tbl_exam_centre_practical_centre cannot be reverted.\n";

        return false;
    }
    */
}
