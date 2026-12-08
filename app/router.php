<?php
$ROUTES = [];
$ADMIN_ROUTES = [];

function route(string $method, string $pattern, callable $fn): void { global $ROUTES; $ROUTES[] = [$method, $pattern, $fn]; }
function aroute(string $method, string $pattern, callable $fn): void { global $ADMIN_ROUTES; $ADMIN_ROUTES[] = [$method, $pattern, $fn]; }

function dispatch(array $table, string $method, string $path): void
{
    foreach ($table as [$m, $pat, $fn]) {
        if ($m !== $method && !($m === 'GET' && $method === 'HEAD')) continue;
        $re = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pat) . '$#u';
        if (preg_match($re, $path, $mm)) {
            $args = [];
            foreach ($mm as $k => $v) if (is_string($k)) $args[] = $v;
            $fn(...$args);
            return;
        }
    }
    not_found();
}
