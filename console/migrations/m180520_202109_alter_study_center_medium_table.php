<?php

use yii\db\Migration;

/**
 * Class m180520_202109_alter_study_center_medium_table
 */
class m180520_202109_alter_study_center_medium_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `study_center_medium`  
  DROP FOREIGN KEY `fk_study_center_medium_study_medium_code`;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180520_202109_alter_study_center_medium_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180520_202109_alter_study_center_medium_table cannot be reverted.\n";

        return false;
    }
    */
}
