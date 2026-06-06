<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Services\UserService;

$service = new UserService();

echo '<pre>';
print_r($service->getUsers());
echo '</pre>';

test github desktop