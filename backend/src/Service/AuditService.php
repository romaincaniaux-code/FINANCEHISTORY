<?php

namespace App\Service;

use Doctrine\DBAL\Connection;

class AuditService
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    public function enregistrer(int $transactionId, string $action, ?array $anciennes, ?array $nouvelles): void
    {
        $this->connection->insert('audit_transaction', [
            'transaction_id' => $transactionId,
            'action' => $action,
            'anciennes_valeurs' => $anciennes === null ? null : json_encode($anciennes),
            'nouvelles_valeurs' => $nouvelles === null ? null : json_encode($nouvelles),
            'date_action' => date('Y-m-d H:i:s'),
        ]);
    }
}
