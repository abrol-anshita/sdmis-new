<?php

use yii\db\Migration;

/**
 * Class m180625_164752_alter_student_table
 */
class m180625_164752_alter_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->db->createCommand("ALTER TABLE `student` CHANGE `stream_code` `stream_code` TINYINT(1) NULL, CHANGE `block_code` `block_code` SMALLINT(6) NULL, CHANGE `country_code` `country_code` SMALLINT(6) NULL, CHANGE `state_code` `state_code` SMALLINT(6) NULL, CHANGE `district_code` `district_code` INT(11) NULL; ")->execute();
//        $this->db->createCommand("ALTER TABLE `student` ADD CONSTRAINT `student_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;  ")->execute();
//        $this->db->createCommand("ALTER TABLE `student` ADD CONSTRAINT `student_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `student_block_code` FOREIGN KEY (`block_code`) REFERENCES `block`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `student_course_code` FOREIGN KEY (`course_code`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//        $this->db->createCommand("ALTER TABLE `student` ADD CONSTRAINT `student_country_code` FOREIGN KEY (`country_code`) REFERENCES `country`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//        $this->db->createCommand("ALTER TABLE `student` ADD CONSTRAINT `student_state_code` FOREIGN KEY (`state_code`) REFERENCES `state`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//        $this->db->createCommand("ALTER TABLE `student` CHANGE `state_code` `state_code` MEDIUMINT(9) NULL, ADD CONSTRAINT `student_state_code` FOREIGN KEY (`state_code`) REFERENCES `state`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//        $this->db->createCommand("ALTER TABLE `student` ADD CONSTRAINT `student_district_code` FOREIGN KEY (`district_code`) REFERENCES `district`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//        
//        $this->db->createCommand("DROP TABLE `auth_assignment`; ")->execute();
//        $this->db->createCommand("DROP TABLE `auth_item_child`; ")->execute();
//        $this->db->createCommand("DROP TABLE `auth_item`;  ")->execute();
//        $this->db->createCommand("DROP TABLE `auth_rule`;   ")->execute();
//        
//        $this->db->createCommand("CREATE TABLE `user_connection`( `id` INT NOT NULL AUTO_INCREMENT, `user_id` INT, `regional_code` INT, `exam_center_id` INT, PRIMARY KEY (`id`), CONSTRAINT `user_connection_user_id` FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE, CONSTRAINT `user_connection_regional_code` FOREIGN KEY (`regional_code`) REFERENCES `regional`(`code`) ON UPDATE NO ACTION ON DELETE CASCADE, CONSTRAINT `user_connection_exam_center_id` FOREIGN KEY (`exam_center_id`) REFERENCES `exam_center`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE );  ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180625_164752_alter_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180625_164752_alter_student_table cannot be reverted.\n";

        return false;
    }
    */
}
