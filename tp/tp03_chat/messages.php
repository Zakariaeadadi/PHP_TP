<?php
// Fragment HTML des messages (appelé périodiquement par le JavaScript)
require_once __DIR__ . '/../common/bootstrap.php';
require_once __DIR__ . '/lib.php';
chat_render(db());
