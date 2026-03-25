<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/core/Router.php';

header("Content-Type: application/json");

Router::route();