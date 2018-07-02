<?php

use yii\db\Migration;

/**
 * Class m180702_120948_alter_study_center_table
 */
class m180702_120948_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
  CHANGE `code` `code` VARCHAR(6) NOT NULL;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_120948_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_120948_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
