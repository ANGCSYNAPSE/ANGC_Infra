<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Enables the supported manual channels for payment-plan dues. */
class AddDuePaymentChannels extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('payments')) {
            // payment_method used to be a restrictive ENUM. Make it a bounded
            // text field so the approved manual channels cannot be rejected by
            // MySQL and existing legacy payment labels remain intact.
            $this->db->query(
                'ALTER TABLE `payments` MODIFY `payment_method` VARCHAR(50) NOT NULL'
            );
        }
    }

    public function down()
    {
        // Existing due-payment records may use the added channels, so narrowing
        // the enum would risk corrupting valid payment history. Intentionally no-op.
    }
}
