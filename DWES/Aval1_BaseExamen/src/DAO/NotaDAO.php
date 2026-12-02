<?php

namespace App\DAO;

use App\Database\DBConnection;
use App\Model\Nota;
use InvalidArgumentException;
use PDO;

/**
 * @implements IDbAccess<Nota>
 */
class NotaDAO implements IDbAccess
{
    // Cada fila es converteix en un objecte Lead
    private const MODE = PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE;

    public function __construct(private DBConnection $connexio) {}

    public function findAll(): array
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->query(
            'SELECT id, text, usuari_id, lead_id, data_creacio
             FROM notes
             ORDER BY data_creacio DESC, id DESC'
        );

        return $stmt->fetchAll(self::MODE, Nota::class);
    }

    public function findById(int $id): ?Nota
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT id, text, usuari_id, lead_id, data_creacio
             FROM notes
             WHERE id = :id'
        );

        $stmt->setFetchMode(self::MODE, Nota::class);
        $stmt->execute(['id' => $id]);

        $nota = $stmt->fetch();

        return $nota === false ? null : $nota;
    }

    public function findByLead(int $leadId): array
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT id, text, usuari_id, lead_id, data_creacio
             FROM notes
             WHERE lead_id = :lead_id'
        );

        $stmt->setFetchMode(self::MODE, Nota::class);
        $stmt->execute(['lead_id' => $leadId]);

       return $stmt->fetchAll();
    }

    public function insert(object $nota): int
    {
        $nota = $this->comprovarNota($nota);
        $pdo = $this->connexio->getPDO();

        // L'id el genera MySQL: no s'envia
        $stmt = $pdo->prepare(
            'INSERT INTO notes
                (text, usuari_id, lead_id)
             VALUES
                (:text, :usuari_id, :lead_id)'
        );

        $stmt->execute([
            'text'       => $nota->getText(),
            'usuari_id'  => $nota->getUsuariId(),
            'lead_id'    => $nota->getLeadId()
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function update(object $nota): void
    {
        //No cal implementar-la perquè la lògica de negoci diu que no s'han de poder actualitzar
    }

    public function delete(int $id): void
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'DELETE FROM notes WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
    }

    /**
     * Comprova que l'entitat és un Lead (el instanceof del punt 5).
     */
    private function comprovarNota(object $entitat): Nota
    {
        if (!$entitat instanceof Nota) {
            throw new InvalidArgumentException(
                'NotaDAO només accepta objectes Nota.'
            );
        }

        return $entitat;
    }

    public function comptarPerLead(): array {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->query(
            'SELECT lead_id as id, COUNT(*) as num_notes
             FROM notes
             GROUP BY lead_id'
        );

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    }
}
