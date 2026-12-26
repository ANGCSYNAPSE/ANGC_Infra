<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Records when Accounts has successfully issued a payment invoice by email. */
class AddPaymentInvoiceSentStatus extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('payments', false) && ! $this->db->fieldExists('invoice_sent_at', 'payments')) {
            $this->forge->addColumn('payments', [
                'invoice_sent_at' => [
                    'type'    => 'DATETIME',
                    'null'    => true,
                    'comment' => 'Set after the official payment invoice/receipt email is sent',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('payments', false) && $this->db->fieldExists('invoice_sent_at', 'payments')) {
            $this->forge->dropColumn('payments', 'invoice_sent_at');
        }
    }
}
