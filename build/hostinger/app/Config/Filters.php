<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     *
     * @var array<string, class-string|list<class-string>>
     *
     * [filter_name => classname]
     * or [filter_name => [classname1, classname2, ...]]
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        'auth'          => \App\Filters\AuthFilter::class,      // Custom Auth filter
        'permission'    => \App\Filters\PermissionFilter::class, // Custom Permission filter
        'maintenance'   => \App\Filters\MaintenanceFilter::class, // Add this line
        'api_guard'     => \App\Filters\ApiKeyFilter::class,
        'inlineicons'   => \App\Filters\InlineIcons::class,    // server-side Feather icons (no blank icons while loading)
        'apiauth'       => \App\Filters\ApiAuthFilter::class,   // Mobile API Bearer-token guard
        'once'          => \App\Filters\DuplicateSubmitFilter::class, // refuses a double-clicked / double-submitted request
        'sessionsync'   => \App\Filters\SessionSyncFilter::class,     // refreshes status / rank / role in the session from the DB
        'postlimit'     => \App\Filters\PostLimitFilter::class,       // a form too large for PHP is refused with the reason (before csrf)
        'network'       => \App\Filters\NetworkFilter::class,         // plain investors (not sub-brokers): no team / income / withdrawals / rank pages
        'access'        => \App\Filters\AccessFilter::class,          // who may run which action (Config\Access)
        'nomarkup'      => \App\Filters\NoMarkupFilter::class,        // members and visitors cannot send HTML tags
    ];

    /**
     * List of special required filters.
     *
     * The filters listed here are special. They are applied before and after
     * other kinds of filters, and always applied even if a route does not exist.
     *
     * Filters set by default provide framework functionality. If removed,
     * those functions will no longer work.
     *
     * @see https://codeigniter.com/user_guide/incoming/filters.html#provided-filters
     *
     * @var array{before: list<string>, after: list<string>}
     */
    public array $required = [
        'before' => [
            'forcehttps', // Force Global Secure Requests
            'pagecache',  // Web Page Caching
        ],
        'after' => [
            'pagecache',   // Web Page Caching
            'performance', // Performance Metrics
        ],
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     *
     * @var array{
     *     before: array<string, array{except: list<string>|string}>|list<string>,
     *     after: array<string, array{except: list<string>|string}>|list<string>
     * }
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            'postlimit',   // before csrf: an oversized post loses its CSRF token too (see App\Filters\PostLimitFilter)
            'csrf' => ['except' => ['users/pendingrecords', 'users/vrecords', 'users/records', 'users/rejrecords', 'payments/gateway-callback', 'payments/gateway-webhook', 'api/*']], // Enable CSRF protection globally (api/* uses Bearer-token auth, not CSRF)
            // 'csrf' => ['except' => [ 'users/records', 'users/rejrecords']], // Enable CSRF protection globally
            // 'invalidchars',
            'maintenance' => ['except' => ['maintenance', 'maintenance/status', 'login', 'admin/login', 'logout', '/', 'auth-status', 'api/lead.php', 'about', 'contact', 'privacy', 'terms', 'plots', 'team', 'projects', 'projects/nivara-grand', 'hi', 'hi/*', 'refund', 'cancellation', 'cookie-policy', 'tnc', 'payments/gateway-webhook', 'cron/payments/abandonStale']],
            'once',   // double-click guard for POST/PUT/PATCH/DELETE (see App\Filters\DuplicateSubmitFilter)
            'sessionsync' => ['except' => ['api/*', 'login', 'admin/login', 'logout']],   // pages show the member's current status, not the one from login
            'access',        // after sessionsync, so role and status come from the database
            'nomarkup' => ['except' => ['payments/gateway-webhook', 'api/lead.php']],   // signed Razorpay JSON; website enquiries are cleaned and shown as text
        ],
        'after' => [
            'inlineicons',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'POST' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don't expect could bypass the filter.
     *
     * @var array<string, list<string>>
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     *
     * @var array<string, array<string, list<string>>>
     */
    public array $filters = [
        // Ensure 'cors' is assigned to run globally BEFORE anything else on the API path
        'cors' => [
            'before' => ['api/v1/*'],
            'after'  => ['api/v1/*']
        ],
    ];
}
