
<?php

/*
|--------------------------------------------------------------------------
| Public Services Page
|--------------------------------------------------------------------------
| Reuse the existing services listing and its complete functionality.
| Inject the public-only stylesheet into the document head.
| The original shared view remains unchanged.
|--------------------------------------------------------------------------
*/

ob_start();

require APP_ROOT . '/app/views/services/index.php';

$pageHtml = ob_get_clean();

$stylesheet = '
<link
    rel="stylesheet"
    href="' . htmlspecialchars(
        APP_URL . '/assets/css/public-services.css?v=2',
        ENT_QUOTES,
        'UTF-8'
    ) . '"
>
';

if (stripos($pageHtml, '</head>') !== false) {

    $pageHtml = preg_replace(
        '/<\/head>/i',
        $stylesheet . '</head>',
        $pageHtml,
        1
    );

}

echo $pageHtml;
