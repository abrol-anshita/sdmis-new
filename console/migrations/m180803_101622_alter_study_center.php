<?php

use yii\db\Migration;

/**
 * Class m180803_101622_alter_study_center
 */
class m180803_101622_alter_study_center extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
            DROP INDEX `unique_name`;")->execute();
        
        $this->db->createCommand("ALTER TABLE `study_center`   
            CHANGE `std_code` `std_code` VARCHAR(50) CHARSET latin1 COLLATE latin1_swedish_ci NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180803_101622_alter_study_center cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180803_101622_alter_study_center cannot be reverted.\n";

        return false;
    }
    */
}
