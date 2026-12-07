<?php

use Plugins\ceditor\Controllers\AssetController;

$r->addRoute('GET', '/ceditor/asset/{file:js|css}', [AssetController::class, 'serve']);
