<?php
declare(strict_types=1);
namespace App;

final class Kernel extends \GalacticShrine\Ender\Application\WebKernel
{
    protected function CreateDatabaseConnection(\GalacticShrine\Ender\Application\DatabaseProfile $Database, \GalacticShrine\Ender\Application\Configuration $Configuration): \Doctrine\DBAL\Connection
    {
        return \App\Factory\DoctrineFactory::Connection($Configuration, $this->Runtime);
    }
}
