<?php
// TicketNow - configuração PHP (XAMPP)
declare(strict_types=1);

// Ajuste se necessário
define('TN_ADMIN_USER', 'admin');
define('TN_ADMIN_PASS', 'Admin123'); // senha do gerente

// MySQL (opcional). Se falhar a conexão, usa arquivos JSON em /data
define('TN_DB_HOST', '127.0.0.1');
define('TN_DB_PORT', 3306);
define('TN_DB_USER', 'root');
define('TN_DB_PASS', '');
define('TN_DB_NAME', 'ticketnow');
define('TN_USE_MYSQL', true); // MySQL como armazenamento principal; migra JSON automaticamente

define('TN_DATA_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data');
define('TN_UPLOAD_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads');
define('TN_SESSION_HOURS', 4);

// E-mail (opcional - recuperação de senha / suporte)
define('TN_BREVO_API_KEY', '');
define('TN_BREVO_SENDER', '');
define('TN_SUPPORT_EMAIL', '');

date_default_timezone_set('America/Sao_Paulo');
header_remove('X-Powered-By');
