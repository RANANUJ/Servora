
<?php

require_once __DIR__ . '/../app/core/bootstrap.php';

$router = new Router();

require_once APP_ROOT . '/routes/web.php';

$router->dispatch();
