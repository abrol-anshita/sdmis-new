<?php

use yii\db\Migration;

/**
 * Class m191123_101509_alter_center_registration
 */
class m191123_101509_alter_center_registration extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `center_registration` DROP INDEX `other_registration_composite_location`;")->execute();
        Yii::$app->db->createCommand("ALTER TABLE `center_registration` DROP INDEX `other_registration_composite_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191123_101509_alter_center_registration cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191123_101509_alter_center_registration cannot be reverted.\n";

        return false;
    }
    */
}
