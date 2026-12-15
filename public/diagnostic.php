<?php

header('Content-Type: text/plain');

echo "Laravel deployment diagnostic\n";
echo 'PHP: '.PHP_VERSION."\n";
echo 'Vendor: '.(file_exists(__DIR__.'/../vendor/autoload.php') ? 'present' : 'missing')."\n";
echo 'APP_KEY: '.(! empty(getenv('APP_KEY')) ? 'set' : 'missing')."\n";
echo 'DB_HOST: '.(! empty(getenv('DB_HOST')) ? 'set' : 'missing')."\n";
echo 'DB_NAME: '.(! empty(getenv('DB_NAME')) ? getenv('DB_NAME') : 'missing')."\n";
