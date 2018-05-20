<?php

use yii\db\Migration;

/**
 * Class m180520_171713_alter_study_center_relation_tables
 */
class m180520_171713_alter_study_center_relation_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `study_center_course`   
          ADD COLUMN `study_center_code` INT NULL FIRST, 
          ADD  INDEX `study_center_course_study_center_code` (`study_center_code`),
          ADD CONSTRAINT `study_center_course_study_center_code_study_center_course` FOREIGN KEY (`study_center_code`) REFERENCES `study_center`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
        ")->execute();

        $this->db->createCommand("ALTER TABLE  `study_center_medium`   
          ADD COLUMN `study_center_code` INT NULL FIRST, 
          ADD  INDEX `study_center_medium_study_study_center_code` (`study_center_code`),
          ADD CONSTRAINT `fk_study_center_medium_study_center_code_study_center_code` FOREIGN KEY (`study_center_code`) REFERENCES  `study_center`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;

        ALTER TABLE `study_center_medium` DROP FOREIGN KEY `fk_study_center_medium_study_medium_code`;

        ALTER TABLE  `study_center_medium` ADD CONSTRAINT `fk_study_center_medium_study_medium_code` FOREIGN KEY (`study_medium_code`) REFERENCES  `study_medium`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
        ")->execute();

                $this->db->createCommand("ALTER TABLE  `study_center_seat`   
          ADD COLUMN `study_center_code` INT NULL FIRST, 
          ADD  INDEX `study_center_seat_study_center_code` (`study_center_code`),
          ADD CONSTRAINT `fk_study_center_seat_study_center_code_study_center_code` FOREIGN KEY (`study_center_code`) REFERENCES  `study_center`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180520_171713_alter_study_center_relation_tables cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180520_171713_alter_study_center_relation_tables cannot be reverted.\n";

        return false;
    }
    */
}
