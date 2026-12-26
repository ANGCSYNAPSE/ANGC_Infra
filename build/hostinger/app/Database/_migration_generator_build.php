<?php

// Step 2 of 2. Turns diff.json into guarded SQL. See DEPLOYMENT.md.
$S='/private/tmp/claude-501/-Volumes-Data-task/62a40129-9547-458a-aed3-a8f5379e6279/scratchpad';
$d = json_decode(file_get_contents("$S/diff.json"), true);
$out = [];
$o = function(string $s) use (&$out) { $out[] = $s; };

// Guarded ALTER: information_schema + PREPARE. Portable across MySQL and
// MariaDB — "ADD COLUMN IF NOT EXISTS" is MariaDB-only and production is
// MariaDB, but staging and local are MySQL, so the file must run on both.
$guardCol = function(string $t, string $c, string $ddl) use ($o) {
    $o("SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = '$t' AND column_name = '$c');");
    $o("SET @s := IF(@c = 0, 'ALTER TABLE `$t` ADD COLUMN " . str_replace("'", "''", $ddl) . "',
                     'SELECT ''skip: $t.$c'' AS note');");
    $o("PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;");
    $o("");
};
$guardIdx = function(string $t, string $name, string $cols, bool $unique) use ($o) {
    $kind = $unique ? 'UNIQUE INDEX' : 'INDEX';
    $o("SET @c := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = '$t' AND index_name = '$name');");
    $o("SET @s := IF(@c = 0, 'ALTER TABLE `$t` ADD $kind `$name` ($cols)',
                     'SELECT ''skip: index $t.$name'' AS note');");
    $o("PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;");
    $o("");
};

// ── Tables ───────────────────────────────────────────────────────────────────
$o("-- ═══ 1. NEW TABLES ═══════════════════════════════════════════════════════");
$o("-- CREATE TABLE IF NOT EXISTS is honoured identically by MySQL and MariaDB,");
$o("-- so these need no information_schema guard.");
$o("");

// Order by dependency: a table carrying a FOREIGN KEY must be created after the
// table it references. Alphabetical order put user_list_members before
// user_lists and the run died on "Failed to open the referenced table".
$deps = [];
foreach ($d['tables'] as $t) {
    preg_match_all('/REFERENCES `([^`]+)`/i', $d['ddl'][$t], $m);
    $deps[$t] = array_values(array_intersect(array_unique($m[1]), $d['tables']));
}
$ordered = []; $seen = [];
$visit = function($t) use (&$visit, &$ordered, &$seen, $deps) {
    if (isset($seen[$t])) return;
    $seen[$t] = true;
    foreach ($deps[$t] ?? [] as $dep) $visit($dep);
    $ordered[] = $t;
};
foreach ($d['tables'] as $t) $visit($t);

foreach ($ordered as $t) {
    $ddl = $d['ddl'][$t];
    $ddl = preg_replace('/^CREATE TABLE /', 'CREATE TABLE IF NOT EXISTS ', $ddl);
    // Normalise to a collation both servers have. Production is MariaDB 11.8
    // whose default is utf8mb4_uca1400_ai_ci; MySQL 8.4 does not know that name.
    // Table-level and column-level collation use DIFFERENT syntax: the table
    // option is COLLATE=x, an inline column clause is COLLATE x. One regex for
    // both produced 'COLLATE=utf8mb4_general_ci' inside a column definition,
    // which is a syntax error. Strip inline clauses (columns inherit the table
    // default) and set the table option explicitly.
    $ddl = preg_replace('/\s+CHARACTER SET \w+/i', '', $ddl);
    $ddl = preg_replace('/\s+COLLATE\s+(?!=)\w+/i', '', $ddl);
    $ddl = preg_replace('/COLLATE=\w+/i', 'COLLATE=utf8mb4_general_ci', $ddl);
    $ddl = preg_replace('/CHARSET=\w+/i', 'CHARSET=utf8mb4', $ddl);
    $o("-- $t");
    $o($ddl . ";");
    $o("");
}

// ── Columns ──────────────────────────────────────────────────────────────────
$o("-- ═══ 2. NEW COLUMNS ══════════════════════════════════════════════════════");
$o("");
$special = [];
foreach ($d['coldefs'] as $c) {
    // A NOT NULL column with no default cannot be added to a populated table.
    // Handled separately below: add nullable, backfill, then tighten.
    if (str_contains($c['ddl'], 'NOT NULL') && !str_contains($c['ddl'], 'DEFAULT')) {
        $special[] = $c; continue;
    }
    // Handled in section 3: adding it fills existing rows with 'selected',
    // which would hide every current project from every member.
    if ($c['t'] === 'projects' && $c['c'] === 'access_mode') { continue; }
    $guardCol($c['t'], $c['c'], $c['ddl']);
}
file_put_contents("$S/special.json", json_encode($special, JSON_PRETTY_PRINT));

// ── Indexes ──────────────────────────────────────────────────────────────────
$o("-- ═══ 4. INDEXES ══════════════════════════════════════════════════════════");
$o("");
foreach ($d['indexes'] as $i) {
    $guardIdx($i['table_name'], $i['index_name'], $i['cols'], (int)$i['non_unique'] === 0);
}

file_put_contents("$S/parts.sql", implode("\n", $out));
printf("generated %d lines; %d special NOT NULL columns: %s\n",
    count($out), count($special), implode(', ', array_map(fn($c)=>$c['t'].'.'.$c['c'], $special)));
