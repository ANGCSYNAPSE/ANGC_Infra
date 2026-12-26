<?php // app/Helpers/bank_helper.php

if (! function_exists('bank_names')) {
    /**
     * Active bank names for the "Add Bank Account" dropdown. Lets shared views
     * (e.g. the withdrawal modal) populate the list without every controller
     * having to pass it in.
     */
    function bank_names(): array
    {
        return (new \App\Models\BankModel())->activeNames();
    }
}
