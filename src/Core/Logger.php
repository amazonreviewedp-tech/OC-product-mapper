<?php

declare(strict_types=1);

namespace OCWM\Core;

use OCWM\DB\LogsDAO;

final class Logger
{
    private LogsDAO $dao;

    public function __construct(LogsDAO $dao)
    {
        $this->dao = $dao;
    }

    public function info(string $context, string $message): void
    {
        $this->dao->insert($context, $message, 'INFO');
    }

    public function warn(string $context, string $message): void
    {
        $this->dao->insert($context, $message, 'WARN');
    }

    public function error(string $context, string $message): void
    {
        $this->dao->insert($context, $message, 'ERROR');
    }
}
