<?php

use yii\db\Migration;

/**
 * Class m180517_132600_create_table_study_center_medium
 */
class m180517_132600_create_table_study_center_medium extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE  `study_center_medium`(  
  `study_medium_code` SMALLINT(10),
  `study_center_id` INT,
  INDEX `study_center_medium_study_medium_code` (`study_medium_code`),
  INDEX `study_center_medium_study_center_id` (`study_center_id`),
  CONSTRAINT `fk_study_center_medium_study_medium_code` FOREIGN KEY (`study_medium_code`) REFERENCES  `study_medium`(`code`) ON UPDATE NO ACTION ON DELETE CASCADE,
  CONSTRAINT `fk_study_center_medium_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES  `study_center`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE
);
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_132600_create_table_study_center_medium cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_132600_create_table_study_center_medium cannot be reverted.\n";

        return false;
    }
    */
}
