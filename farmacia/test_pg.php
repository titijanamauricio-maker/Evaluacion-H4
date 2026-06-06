<?php
$c = pg_connect("host=127.0.0.1 port=5432 dbname=postgres user=postgres password='' connect_timeout=5");
var_dump($c);
if ($c) {
    echo "OK\n";
    pg_close($c);
} else {
    echo "FAIL\n";
}
