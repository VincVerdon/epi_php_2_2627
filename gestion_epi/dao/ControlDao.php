<?php
namespace dao;

use PDO;
use model\Control;

/**
 * Data access object for material controls.
 */
class ControlDao extends Dao
{
    /**
     * Converts a database row into a Control object.
     *
     * @param array $row Database row
     * @return Control
     */
    private function hydrate(array $row): Control
    {
        return new Control(
            (int) $row['id_user'],
            (int) $row['id_material'],
            $row['date'],
            $row['report'],
            (bool) $row['is_exceptional']
        );
    }

    /**
     * Returns all controls.
     *
     * @return Control[]
     */
    public function readAll(): array
    {
        $controls = [];

        $req = 'SELECT id_user, id_material, date,
                       report, is_exceptional
                FROM control
                ORDER BY date DESC';

        $res = $this->connect->query($req);

        while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
            $controls[] = $this->hydrate($row);
        }

        return $controls;
    }

    /**
     * Returns a control using its composite primary key.
     *
     * @param int $id_user
     * @param int $id_material
     * @param string $date
     * @return Control|null
     */
    public function read(
        int $id_user,
        int $id_material,
        string $date
    ): ?Control {

        $req = 'SELECT id_user, id_material, date,
                       report, is_exceptional
                FROM control
                WHERE id_user = :id_user
                AND id_material = :id_material
                AND date = :date';

        $statement = $this->connect->prepare($req);

        $statement->bindValue(
            ':id_user', $id_user, PDO::PARAM_INT
        );

        $statement->bindValue(
            ':id_material', $id_material, PDO::PARAM_INT
        );

        $statement->bindValue(
            ':date', $date, PDO::PARAM_STR
        );

        $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    /**
     * Inserts a new control.
     *
     * @param Control $control
     * @return bool
     */
    public function create(Control $control): bool
    {
        $req = 'INSERT INTO control
                (id_user, id_material, date,
                 report, is_exceptional)
                VALUES
                (:id_user, :id_material, :date,
                 :report, :is_exceptional)';

        $statement = $this->connect->prepare($req);

        $statement->bindValue(
            ':id_user',
            $control->getIdUser(),
            PDO::PARAM_INT
        );

        $statement->bindValue(
            ':id_material',
            $control->getIdMaterial(),
            PDO::PARAM_INT
        );

        $statement->bindValue(
            ':date',
            $control->getDate(),
            PDO::PARAM_STR
        );

        $statement->bindValue(
            ':report',
            $control->getReport(),
            PDO::PARAM_STR
        );

        $statement->bindValue(
            ':is_exceptional',
            $control->getIsExceptional(),
            PDO::PARAM_BOOL
        );

        return $statement->execute();
    }

    /**
     * Updates an existing control.
     *
     * @param Control $control
     * @return bool
     */
    public function update(Control $control): bool
    {
        $req = 'UPDATE control
                SET report = :report,
                    is_exceptional = :is_exceptional
                WHERE id_user = :id_user
                AND id_material = :id_material
                AND date = :date';

        $statement = $this->connect->prepare($req);

        $statement->bindValue(
            ':report',
            $control->getReport(),
            PDO::PARAM_STR
        );

        $statement->bindValue(
            ':is_exceptional',
            $control->getIsExceptional(),
            PDO::PARAM_BOOL
        );

        $statement->bindValue(
            ':id_user',
            $control->getIdUser(),
            PDO::PARAM_INT
        );

        $statement->bindValue(
            ':id_material',
            $control->getIdMaterial(),
            PDO::PARAM_INT
        );

        $statement->bindValue(
            ':date',
            $control->getDate(),
            PDO::PARAM_STR
        );

        return $statement->execute();
    }

    /**
     * Deletes a control using its composite primary key.
     *
     * @param int $id_user
     * @param int $id_material
     * @param string $date
     * @return bool
     */
    public function delete(
        int $id_user,
        int $id_material,
        string $date
    ): bool {

        $req = 'DELETE FROM control
                WHERE id_user = :id_user
                AND id_material = :id_material
                AND date = :date';

        $statement = $this->connect->prepare($req);

        $statement->bindValue(
            ':id_user', $id_user, PDO::PARAM_INT
        );

        $statement->bindValue(
            ':id_material', $id_material, PDO::PARAM_INT
        );

        $statement->bindValue(
            ':date', $date, PDO::PARAM_STR
        );

        return $statement->execute();
    }
}
