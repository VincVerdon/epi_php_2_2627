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




/**
 * Builds SQL conditions from search filters.
 *
 * @param array $filters Search criteria.
 * @return array SQL conditions and parameters.
 */
private function buildFilters(array $filters): array
{
    $conditions = [];
    $parameters = [];

    if (isset($filters['id_material'])) {

        $conditions[] = 'id_material = :id_material';

        $parameters[':id_material'] = [
            $filters['id_material'],
            PDO::PARAM_INT
        ];
    }

    if (isset($filters['id_user'])) {

        $conditions[] = 'id_user = :id_user';

        $parameters[':id_user'] = [
            $filters['id_user'],
            PDO::PARAM_INT
        ];
    }

    if (isset($filters['is_exceptional'])) {

        $conditions[] =
            'is_exceptional = :is_exceptional';

        $parameters[':is_exceptional'] = [
            $filters['is_exceptional'],
            PDO::PARAM_BOOL
        ];
    }

    if (isset($filters['date_start'])) {

        $conditions[] = 'date >= :date_start';

        $parameters[':date_start'] = [
            $filters['date_start'],
            PDO::PARAM_STR
        ];
    }

    if (isset($filters['date_end'])) {

        $conditions[] = 'date <= :date_end';

        $parameters[':date_end'] = [
            $filters['date_end'],
            PDO::PARAM_STR
        ];
    }

    if (isset($filters['report'])) {

        $conditions[] =
            "report LIKE :report ESCAPE '!'";

        $report = strtr(
            $filters['report'],
            [
                '!' => '!!',
                '%' => '!%',
                '_' => '!_'
            ]
        );

        $parameters[':report'] = [
            '%' . $report . '%',
            PDO::PARAM_STR
        ];
    }

    $where = '';

    if (!empty($conditions)) {

        $where = ' WHERE '
            . implode(' AND ', $conditions);
    }

    return [
        'where' => $where,
        'parameters' => $parameters
    ];
}


/**
 * Searches controls using filters and pagination.
 *
 * @param array $filters Search criteria.
 * @param int $limit Maximum number of results.
 * @param int $offset Number of skipped results.
 * @return array Matching Control objects.
 */
public function search(
    array $filters,
    int $limit = 10,
    int $offset = 0
): array
{
    $limit = max(1, min(100, $limit));
    $offset = max(0, $offset);

    $query = $this->buildFilters($filters);

    $req = 'SELECT id_user,
                   id_material,
                   date,
                   report,
                   is_exceptional
            FROM control';

    $req .= $query['where'];

    $req .= ' ORDER BY date DESC,
                       id_user ASC,
                       id_material ASC
              LIMIT :limit OFFSET :offset';

    $statement = $this->connect->prepare($req);

    foreach (
        $query['parameters'] as $name => $parameter
    ) {

        $statement->bindValue(
            $name,
            $parameter[0],
            $parameter[1]
        );
    }

    $statement->bindValue(
        ':limit',
        $limit,
        PDO::PARAM_INT
    );

    $statement->bindValue(
        ':offset',
        $offset,
        PDO::PARAM_INT
    );

    $statement->execute();

    $controls = [];

    while (
        $row = $statement->fetch(PDO::FETCH_ASSOC)
    ) {

        $controls[] = $this->hydrate($row);
    }

    return $controls;
}


/**
 * Counts controls matching the search filters.
 *
 * @param array $filters Search criteria.
 * @return int Number of matching controls.
 */
public function countFiltered(array $filters): int
{
    $query = $this->buildFilters($filters);

    $req = 'SELECT COUNT(*) FROM control';

    $req .= $query['where'];

    $statement = $this->connect->prepare($req);

    foreach (
        $query['parameters'] as $name => $parameter
    ) {

        $statement->bindValue(
            $name,
            $parameter[0],
            $parameter[1]
        );
    }

    $statement->execute();

    return (int) $statement->fetchColumn();
}


/**
 * Returns global control statistics.
 *
 * @return array Control statistics.
 */
public function getStatistics(): array
{
    $req = 'SELECT
                COUNT(*) AS total,

                COALESCE(
                    SUM(
                        CASE
                            WHEN is_exceptional = 0
                            THEN 1 ELSE 0
                        END
                    ), 0
                ) AS periodic,

                COALESCE(
                    SUM(
                        CASE
                            WHEN is_exceptional = 1
                            THEN 1 ELSE 0
                        END
                    ), 0
                ) AS exceptional

            FROM control';

    $statement = $this->connect->query($req);

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    return [
        'total' => (int) $row['total'],
        'periodic' => (int) $row['periodic'],
        'exceptional' => (int) $row['exceptional']
    ];
}

}
