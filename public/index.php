<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'd2c-subscription-box-customizer-symfony-php-v2026-b56',
    'category' => 'D2C Recurring Subscription Box Customizer & Fulfillment',
    'tech' => 'PHP 8.3 / Symfony 7 Enterprise Modular Framework',
    'source' => 'GitLab PHP Group (gitlab.com/symfony-enterprise/modular-framework)',
    'status' => 'OPERATIONAL',
    'timestamp' => time()
]);
