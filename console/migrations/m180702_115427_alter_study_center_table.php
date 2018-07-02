<?php

use yii\db\Migration;

/**
 * Class m180702_115427_alter_study_center_table
 */
class m180702_115427_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
  CHANGE `name` `name` VARCHAR(100) CHARSET latin1 COLLATE latin1_swedish_ci NULL;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_115427_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_115427_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
