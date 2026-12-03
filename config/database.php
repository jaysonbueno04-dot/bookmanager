<?php

declare(strict_types=1);

class Database
{
    private string \$host;
    private string \$dbname;
    private string \$user;
    private string \$pass;
    private ?PDO \$connection = null;

    public function __construct(
        string \$host = 'localhost',
        string \$dbname = 'dblibreria',
        string \$user = 'root',
        string \$pass = ''
    ) {
        $this->host =$host;
        $this->dbname =$dbname;
        $this->user =$user;
        $this->pass =$pass;
    }

    public function getConnection(): PDO
    {
        if ($this->connection === null) {$dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=latin1";
            $options = [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false, ];$this->connection = new PDO($dsn,$this->user, $this->pass,$options);
        }

        return \$this->connection;
    }
}