<?php

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /**
     * Override the framework `email` service with App\Libraries\GuardedEmail,
     * so every caller of Services::email() is protected: on non-production
     * environments mail can never reach a real inbox that is not allow-listed.
     * See App\Libraries\GuardedEmail for the rules.
     */
    public static function email($config = null, bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('email', $config);
        }

        $email = new \App\Libraries\GuardedEmail();
        $email->initialize($config ?? config('Email'));

        return $email;
    }
}
