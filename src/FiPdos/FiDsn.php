<?php

namespace Engtuncay\Phputils8\FiPdos;

use Engtuncay\Phputils8\FiApps\FiAppConfig;
use Engtuncay\Phputils8\FiDbs\FiDbTypes;

class FiDsn
{
  public static function createDsn(?string $host = null, ?string $dbname = null, ?string $username = null, ?string $password = null, ?string $dbType = FiDbTypes::MYSQL): string
  {
    //FiAppConfig::$fiLog?->debug( " DbType:(" . $dbType . ")");
    if (empty($host) || empty($dbname) || empty($username)) return "";

    //dbType null ile MYSQL eşitleniyor
    $dbType ??= FiDbTypes::MYSQL;
    $txDsn = "";

    if ($dbType == FiDbTypes::MYSQL) {
      $txDsn = 'mysql:host=' . $host . ';dbname=' . $dbname;
    } elseif ($dbType == FiDbTypes::MSSQL) {
      $txDsn = 'sqlsrv:server=' . $host . ';database=' . $dbname;
    } elseif ($dbType == FiDbTypes::POSTGRESQL) {
      $txDsn = 'pgsql:host=' . $host . ';dbname=' . $dbname;
    } elseif ($dbType == FiDbTypes::ORACLE) {
      $txDsn = 'oci:dbname=' . $dbname . ';host=' . $host;
    } elseif ($dbType == FiDbTypes::SQLITE) {
      $txDsn = 'sqlite:' . $dbname;
    }

    return $txDsn;
  }
}
