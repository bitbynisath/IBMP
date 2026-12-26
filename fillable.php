<?php
foreach (glob(__DIR__ . '/app/Models/*.php') as $f) {
    $s = file_get_contents($f);
    if (preg_match('/protected\s+\$fillable\s*=\s*(\[[\s\S]*?\]);/', $s, $m)) {
        preg_match_all('/[\'"]([a-z0-9_]+)[\'"]\s*(?:,|\])/', $m[1], $x);
        echo basename($f) . ': ' . implode(' | ', array_unique($x[1])) . PHP_EOL;
    }
}
