<?php

use yii\db\Migration;

/**
 * Class m180521_074034_alter_study_center_table
 */
class m180521_074034_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `study_center`   
  DROP COLUMN `course_code`, 
  DROP COLUMN `study_medium_code`;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_074034_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_074034_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
