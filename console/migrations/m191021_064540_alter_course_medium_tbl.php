<?php

use yii\db\Migration;

/**
 * Class m191021_064540_alter_course_medium_tbl
 */
class m191021_064540_alter_course_medium_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_medium`  
            DROP FOREIGN KEY `course_medium_course_code`,
            DROP FOREIGN KEY `course_medium_medium_code`;")->execute();
        
        $this->db->createCommand("ALTER TABLE `course_medium`   
            CHANGE `course_code` `course_code` SMALLINT(2) NOT NULL,
            CHANGE `medium_code` `medium_code` SMALLINT(3) NOT NULL,
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1  NOT NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `created_by` `created_by` INT(11) NULL,
            CHANGE `modified_by` `modified_by` INT(11) NULL,
            ADD CONSTRAINT `course_medium_course_code` FOREIGN KEY (`course_code`) REFERENCES `course`(`code`),
            ADD CONSTRAINT `course_medium_medium_code` FOREIGN KEY (`medium_code`) REFERENCES `medium`(`code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191021_064540_alter_course_medium_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_064540_alter_course_medium_tbl cannot be reverted.\n";

        return false;
    }
    */
}
