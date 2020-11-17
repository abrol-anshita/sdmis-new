<?php

use yii\db\Migration;

/**
 * Class m201117_073140_alter_indexes
 */
class m201117_073140_alter_indexes extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction`   
            ADD INDEX (`status`),
            ADD INDEX (`is_processed`),
            ADD INDEX (`created_on`),
            ADD INDEX (`type`);

            ALTER TABLE `media_process`   
              ADD INDEX (`is_processed`);

            ALTER TABLE `student_subject`   
              ADD INDEX (`is_transfer_of_credit`);


            ALTER TABLE `student_study_center`   
              ADD INDEX (`perference`);

            ALTER TABLE `student`   
              ADD INDEX (`pay_status`);");
                
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201117_073140_alter_indexes cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201117_073140_alter_indexes cannot be reverted.\n";

        return false;
    }
    */
}
