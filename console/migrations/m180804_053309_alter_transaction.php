<?php

use yii\db\Migration;

/**
 * Class m180804_053309_alter_transaction
 */
class m180804_053309_alter_transaction extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction`   
            CHANGE `type` `type` ENUM('PAYU','ICICI','UBI','IDBI','HDFC') CHARSET latin1 COLLATE latin1_swedish_ci NULL;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180804_053309_alter_transaction cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180804_053309_alter_transaction cannot be reverted.\n";

        return false;
    }
    */
}
