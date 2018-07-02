<?php

use yii\db\Migration;

/**
 * Class m180702_061513_alter_study_center_table
 */
class m180702_061513_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
  ADD COLUMN `id` INT NOT NULL AUTO_INCREMENT FIRST, 
  DROP PRIMARY KEY,
  ADD PRIMARY KEY (`id`),
  ADD  UNIQUE INDEX `unique_code` (`code`);
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_061513_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_061513_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
