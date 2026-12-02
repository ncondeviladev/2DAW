<?php

namespace App\DAO;

use App\Database\DBConnection;
use App\Model\Usuari;
use InvalidArgumentException;
use PDO;

/**
 * @implements IDbAccess<Usuari>
 */
class UsuariDAO implements IDbAccess
{
    // Cada fila es converteix en un objecte Usuari
    private const MODE = PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE;

    public function __construct(private DBConnection $connexio)
    {
    }

    public function findAll(): array
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->query(
            'SELECT id, usuari, contrasenya, rol, email
             FROM usuaris
             ORDER BY usuari'
        );

        return $stmt->fetchAll(self::MODE, Usuari::class);
    }

    public function findById(int $id): ?Usuari
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT id, usuari, contrasenya, rol, email
             FROM usuaris
             WHERE id = :id'
        );

        $stmt->setFetchMode(self::MODE, Usuari::class);
        $stmt->execute(['id' => $id]);

        $usuari = $stmt->fetch();

        return $usuari === false ? null : $usuari;
    }

    /**
     * Mètode propi d'este DAO: busca un usuari pel seu nom d'accés.
     */
    public function findByUsuari(string $nomUsuari): ?Usuari
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT id, usuari, contrasenya, rol, email
             FROM usuaris
             WHERE usuari = :usuari'
        );

        $stmt->setFetchMode(self::MODE, Usuari::class);
        $stmt->execute(['usuari' => $nomUsuari]);

        $usuari = $stmt->fetch();

        return $usuari === false ? null : $usuari;
    }

    public function insert(object $entitat): int
    {
        $usuari = $this->comprovarUsuari($entitat);
        $pdo = $this->connexio->getPDO();

        // L'id el genera MySQL: no s'envia
        $stmt = $pdo->prepare(
            'INSERT INTO usuaris (usuari, contrasenya, rol, email)
             VALUES (:usuari, :contrasenya, :rol, :email)'
        );

        $stmt->execute([
            'usuari'      => $usuari->getUsuari(),
            'contrasenya' => $usuari->getContrasenyaHash(),
            'rol'         => $usuari->getRol(),
            'email'       => $usuari->getEmail(),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function update(object $entitat): void
    {
        $usuari = $this->comprovarUsuari($entitat);

        if ($usuari->getId() === null) {
            throw new InvalidArgumentException(
                'No es pot actualitzar un usuari sense id.'
            );
        }

        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'UPDATE usuaris
             SET usuari = :usuari,
                 contrasenya = :contrasenya,
                 rol = :rol,
                 email = :email
             WHERE id = :id'
        );

        $stmt->execute([
            'usuari'      => $usuari->getUsuari(),
            'contrasenya' => $usuari->getContrasenyaHash(),
            'rol'         => $usuari->getRol(),
            'id'          => $usuari->getId(),
            'email'       => $usuari->getEmail()
        ]);
    }

    public function delete(int $id): void
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'DELETE FROM usuaris WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
    }

    private function comprovarUsuari(object $entitat): Usuari
    {
        if (!$entitat instanceof Usuari) {
            throw new InvalidArgumentException(
                'UsuariDAO només accepta objectes Usuari.'
            );
        }

        return $entitat;
    }

    public function comprovarSiExistixNomUsuari($nom_usuari): bool {
        
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT id, usuari, contrasenya, rol, email
             FROM usuaris
             WHERE usuari = :usuari'
        );

        $stmt->setFetchMode(self::MODE, Usuari::class);
        $stmt->execute(['usuari' => $nom_usuari]);

        $usuari = $stmt->fetch();

        return $usuari === false ? false : true;


    }
    public function comprovarSiExistixEmail($email_usuari): bool {
        
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT id, usuari, contrasenya, rol, email
             FROM usuaris
             WHERE usuari = :usuari'
        );

        $stmt->setFetchMode(self::MODE, Usuari::class);
        $stmt->execute(['usuari' => $email_usuari]);

        $usuari = $stmt->fetch();

        return $usuari === false ? false : true;


    }
}