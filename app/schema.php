<?php
/* Database schema. Works on MySQL/MariaDB (cPanel) and SQLite. */
function schema_sql(string $driver): array
{
    $pk   = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY';
    $tail = $driver === 'sqlite' ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    $c = 'sort_order INT NOT NULL DEFAULT 0, active TINYINT NOT NULL DEFAULT 1';
    $s = "VARCHAR(255) NOT NULL DEFAULT ''";
    $t = [];

    $t[] = "CREATE TABLE IF NOT EXISTS settings (k VARCHAR(100) NOT NULL PRIMARY KEY, v MEDIUMTEXT)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS admins (id $pk, name $s, email VARCHAR(190) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, pw_changed TINYINT NOT NULL DEFAULT 0, created_at DATETIME)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS users (id $pk, name $s, email VARCHAR(190) NOT NULL UNIQUE, phone VARCHAR(40) NOT NULL DEFAULT '', password VARCHAR(255) NOT NULL, status TINYINT NOT NULL DEFAULT 1, created_at DATETIME)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS login_attempts (id $pk, ip VARCHAR(45) NOT NULL, scope VARCHAR(30) NOT NULL, created_at DATETIME)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS media (id $pk, path $s, name $s, size INT NOT NULL DEFAULT 0, created_at DATETIME)$tail";

    $t[] = "CREATE TABLE IF NOT EXISTS hero_slides (id $pk, chip $s, title $s, intro TEXT, btn1_text VARCHAR(80) NOT NULL DEFAULT '', btn1_url $s, btn2_text VARCHAR(80) NOT NULL DEFAULT '', btn2_url $s, image $s, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS stats (id $pk, icon VARCHAR(80) NOT NULL DEFAULT '', number VARCHAR(20) NOT NULL DEFAULT '0', suffix VARCHAR(10) NOT NULL DEFAULT '', label $s, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS services (id $pk, slug VARCHAR(120) NOT NULL UNIQUE, title $s, icon VARCHAR(80) NOT NULL DEFAULT '', short TEXT, body MEDIUMTEXT, features TEXT, image $s, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS why_us (id $pk, icon VARCHAR(80) NOT NULL DEFAULT '', title $s, text TEXT, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS process_steps (id $pk, icon VARCHAR(80) NOT NULL DEFAULT '', title $s, text TEXT, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS packages (id $pk, category VARCHAR(80) NOT NULL DEFAULT '', name $s, price VARCHAR(60) NOT NULL DEFAULT '', period VARCHAR(60) NOT NULL DEFAULT '', tagline $s, features TEXT, badge VARCHAR(60) NOT NULL DEFAULT '', featured TINYINT NOT NULL DEFAULT 0, cta_text VARCHAR(60) NOT NULL DEFAULT '', $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS projects (id $pk, slug VARCHAR(120) NOT NULL UNIQUE, title $s, category VARCHAR(80) NOT NULL DEFAULT '', short TEXT, body MEDIUMTEXT, image $s, url $s, tech $s, client VARCHAR(120) NOT NULL DEFAULT '', year VARCHAR(10) NOT NULL DEFAULT '', status VARCHAR(40) NOT NULL DEFAULT 'Completed', featured TINYINT NOT NULL DEFAULT 0, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS team (id $pk, slug VARCHAR(120) NOT NULL UNIQUE, name $s, role $s, short TEXT, bio MEDIUMTEXT, photo $s, skills TEXT, experience TEXT, education TEXT, achievements TEXT, email $s, phone VARCHAR(40) NOT NULL DEFAULT '', location $s, facebook $s, linkedin $s, github $s, website $s, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS testimonials (id $pk, name $s, role $s, text TEXT, photo $s, rating INT NOT NULL DEFAULT 5, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS clients (id $pk, name $s, logo $s, url $s, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS tech (id $pk, name VARCHAR(80) NOT NULL DEFAULT '', icon VARCHAR(80) NOT NULL DEFAULT '', $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS faqs (id $pk, question $s, answer TEXT, $c)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS posts (id $pk, slug VARCHAR(160) NOT NULL UNIQUE, title $s, category VARCHAR(80) NOT NULL DEFAULT '', excerpt TEXT, body MEDIUMTEXT, image $s, author VARCHAR(120) NOT NULL DEFAULT '', status VARCHAR(20) NOT NULL DEFAULT 'published', published_at DATETIME, sort_order INT NOT NULL DEFAULT 0, active TINYINT NOT NULL DEFAULT 1)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS pages (id $pk, slug VARCHAR(120) NOT NULL UNIQUE, title $s, body MEDIUMTEXT, sort_order INT NOT NULL DEFAULT 0, active TINYINT NOT NULL DEFAULT 1)$tail";
    $t[] = "CREATE TABLE IF NOT EXISTS messages (id $pk, user_id INT NOT NULL DEFAULT 0, name $s, email $s, phone VARCHAR(40) NOT NULL DEFAULT '', service VARCHAR(150) NOT NULL DEFAULT '', package VARCHAR(150) NOT NULL DEFAULT '', budget VARCHAR(80) NOT NULL DEFAULT '', subject $s, message MEDIUMTEXT, ip VARCHAR(45) NOT NULL DEFAULT '', is_read TINYINT NOT NULL DEFAULT 0, created_at DATETIME)$tail";
    return $t;
}

function create_schema(): void
{
    foreach (schema_sql(DB::$driver) as $sql) DB::$pdo->exec($sql);
}
