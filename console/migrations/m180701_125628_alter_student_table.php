<?php

use yii\db\Migration;

/**
 * Class m180701_125628_alter_student_table
 */
class m180701_125628_alter_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
  ADD  INDEX `student_medium_code` (`medium_code`),
  ADD CONSTRAINT `student_medium_code` FOREIGN KEY (`medium_code`) REFERENCES  `medium`(`code`) ON UPDATE NO ACTION;
")->execute();
        $this->db->createCommand("ALTER TABLE `student`   
  CHANGE `medium_code` `medium_code` SMALLINT(10) NULL  AFTER `district_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180701_125628_alter_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180701_125628_alter_student_table cannot be reverted.\n";

        return false;
    }
    */
}
