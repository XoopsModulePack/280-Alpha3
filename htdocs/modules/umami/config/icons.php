<?php

declare(strict_types=1);

use Xmf\Module\Admin;

$path = Admin::iconUrl('', '16');

return (object) [
    'name' => 'UMAMI IconConfigurator',
    'edit' => '<img src="' . $path . '/edit.png" alt="' . _EDIT . '">',
    'delete' => '<img src="' . $path . '/delete.png" alt="' . _DELETE . '">',
    'clone' => '<img src="' . $path . '/editcopy.png" alt="' . _CLONE . '">',
    'preview' => '<img src="' . $path . '/view.png" alt="' . _PREVIEW . '">',
    'print' => '<img src="' . $path . '/printer.png" alt="' . _PRINT . '">',
    'pdf' => '<img src="' . $path . '/pdf.png" alt="PDF">',
    'add' => '<img src="' . $path . '/add.png" alt="' . _ADD . '">',
    '0' => '<img src="' . $path . '/0.png" alt="0">',
    '1' => '<img src="' . $path . '/1.png" alt="1">',
];
