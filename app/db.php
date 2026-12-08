<?php
/* Thin PDO wrapper (MySQL for hosting, SQLite supported for quick local testing) */
final class DB
{
    public static $pdo = null;
    public static $driver = 'mysql';

    public static function connect(array $c): void
    {
        self::$driver = ($c['driver'] ?? 'mysql') === 'sqlite' ? 'sqlite' : 'mysql';
        if (self::$driver === 'sqlite') {
            $path = $c['path'];
            if ($path[0] !== '/' && !preg_match('#^[A-Za-z]:#', $path)) $path = ROOT . '/' . $path;
            $pdo = new PDO('sqlite:' . $path);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = 'mysql:host=' . $c['host'] . ';port=' . ($c['port'] ?? 3306) . ';dbname=' . $c['name'] . ';charset=utf8mb4';
            $pdo = new PDO($dsn, $c['user'], $c['pass'], [PDO::ATTR_EMULATE_PREPARES => false]);
            $pdo->exec("SET time_zone = '+06:00'");
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        self::$pdo = $pdo;
    }

    public static function q(string $sql, array $p = []): PDOStatement
    {
        $st = self::$pdo->prepare($sql);
        $i = 1;
        foreach ($p as $v) {
            $st->bindValue($i++, $v, is_int($v) ? PDO::PARAM_INT : (is_null($v) ? PDO::PARAM_NULL : PDO::PARAM_STR));
        }
        $st->execute();
        return $st;
    }
    public static function all(string $sql, array $p = []): array { return self::q($sql, $p)->fetchAll(); }
    public static function row(string $sql, array $p = []): ?array { $r = self::q($sql, $p)->fetch(); return $r ?: null; }
    public static function val(string $sql, array $p = [])
    {
        $r = self::q($sql, $p)->fetch(PDO::FETCH_NUM);
        return $r ? $r[0] : null;
    }
    public static function insert(string $t, array $d): int
    {
        $cols = array_keys($d);
        self::q("INSERT INTO $t (" . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($d));
        return (int)self::$pdo->lastInsertId();
    }
    public static function update(string $t, array $d, string $where, array $wp = []): void
    {
        $set = implode(',', array_map(function ($c) { return "$c = ?"; }, array_keys($d)));
        self::q("UPDATE $t SET $set WHERE $where", array_merge(array_values($d), $wp));
    }
    public static function delete(string $t, string $where, array $wp = []): void { self::q("DELETE FROM $t WHERE $where", $wp); }
}
