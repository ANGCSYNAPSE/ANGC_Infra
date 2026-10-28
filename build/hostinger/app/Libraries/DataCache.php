<?php

namespace App\Libraries;

/**
 * Small read-through cache whose entries invalidate THEMSELVES the moment the
 * tables they depend on are written to.
 *
 * How freshness is guaranteed
 * ---------------------------
 * Every cached value is stored under a key that includes a per-table "version".
 * A listener on the framework's DBQuery event (see Config/Events.php) bumps the
 * version of every table touched by an INSERT / UPDATE / DELETE / REPLACE. The next
 * read then builds a different key, misses, and reads the database once — so there is
 * no waiting for a timer to expire. The TTL is only a safety net for writes made
 * outside the application (for example a SQL console).
 *
 * Use it for values that are read on nearly every request but change rarely
 * (permissions, settings, lookups). Do not wrap values that depend on the clock.
 */
class DataCache
{
    private const VERSION_PREFIX = 'dbv_';
    private const DEFAULT_TTL    = 600;

    /** @var array<string,int> per-request memo so the cache backend is hit once per table */
    private static array $versionMemo = [];

    /**
     * @param string[] $tables tables the value depends on
     * @return mixed
     */
    public static function remember(string $key, array $tables, callable $loader, int $ttl = self::DEFAULT_TTL)
    {
        try {
            $cache = cache();
            $full  = 'dc_' . md5($key) . '_' . self::versionStamp($tables);

            $hit = $cache->get($full);
            if (is_array($hit) && array_key_exists('v', $hit)) {
                return $hit['v'];
            }

            $value = $loader();
            $cache->save($full, ['v' => $value], $ttl);

            return $value;
        } catch (\Throwable $e) {
            // A broken cache must never break a page: fall back to the database.
            log_message('warning', '[DataCache] ' . $e->getMessage());

            return $loader();
        }
    }

    public static function bump(string $table): void
    {
        $table = strtolower(trim($table, "` \t\n\r"));
        if ($table === '') {
            return;
        }
        try {
            // microtime keeps two writes in the same second distinct
            $stamp = (string) microtime(true);
            cache()->save(self::VERSION_PREFIX . $table, $stamp, 31536000);
            self::$versionMemo[$table] = $stamp;
        } catch (\Throwable $e) {
            // ignore: the TTL still bounds staleness
        }
    }

    /** DBQuery listener: invalidate every table a write statement touches. */
    public static function onQuery($query): void
    {
        try {
            if (! method_exists($query, 'isWriteType') || ! $query->isWriteType()) {
                return;
            }
            $sql = (string) $query->getOriginalQuery();
            if (preg_match_all('/\b(?:UPDATE|INTO|FROM|JOIN)\s+`?([A-Za-z0-9_]+)`?/i', $sql, $m)) {
                foreach (array_unique($m[1]) as $table) {
                    if (strtolower($table) !== 'ci_sessions') {
                        self::bump($table);
                    }
                }
            }
        } catch (\Throwable $e) {
            // never interfere with the query that triggered us
        }
    }

    private static function versionStamp(array $tables): string
    {
        $parts = [];
        foreach ($tables as $table) {
            $table = strtolower($table);
            if (! isset(self::$versionMemo[$table])) {
                self::$versionMemo[$table] = (string) (cache()->get(self::VERSION_PREFIX . $table) ?? '0');
            }
            $parts[] = self::$versionMemo[$table];
        }

        return md5(implode('|', $parts));
    }
}
