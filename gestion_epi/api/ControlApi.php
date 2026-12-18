<?php
namespace api;

use dao\ControlDao;
use model\Control;
use PDOException;

/**
 * REST API for material controls.
 */
class ControlApi extends Api
{
    /**
     * Routes incoming HTTP requests.
     */
    public function __construct()
    {
        try {
            try {
                parent::__construct();
            } catch (\TypeError $error) {
                $this->sendJson(
                    ['error' => 'Invalid request data'],
                    400
                );
                return;
            }

            $key = null;

            if ($this->option !== '') {
                $key = $this->parseKey($this->option);

                if ($key === null) {
                    $this->sendJson(
                        ['error' => 'Invalid control key'],
                        400
                    );
                    return;
                }
            }

            switch ($this->method) {

                case 'GET':
                    if ($key === null) {
                        $this->listAll();
                    } else {
                        $this->listOne($key);
                    }
                    break;

                case 'POST':
                    if ($key !== null) {
                        $this->sendJson(
                            ['error' => 'Unexpected control key'],
                            400
                        );
                        return;
                    }

                    $this->addOne();
                    break;

                case 'PUT':
                    if ($key === null) {
                        $this->sendJson(
                            ['error' => 'Missing control key'],
                            400
                        );
                        return;
                    }

                    $this->updateOne($key);
                    break;

                case 'DELETE':
                    if ($key === null) {
                        $this->sendJson(
                            ['error' => 'Missing control key'],
                            400
                        );
                        return;
                    }

                    $this->deleteOne($key);
                    break;

                default:
                    header('Allow: GET, POST, PUT, DELETE');

                    $this->sendJson(
                        ['error' => 'Method not allowed'],
                        405
                    );
                    break;
            }

        } catch (PDOException $error) {

            $this->handleDatabaseError($error);

        } catch (\InvalidArgumentException $error) {

            $this->sendJson(
                ['error' => $error->getMessage()],
                400
            );

        } catch (\Throwable $error) {

            error_log($error->getMessage());

            $this->sendJson(
                ['error' => 'Internal server error'],
                500
            );
        }
    }

    /**
     * Extracts the composite primary key.
     *
     * @param string $option
     * @return array|null
     */
    private function parseKey(string $option): ?array
    {
        $parts = explode('-', $option, 3);

        if (count($parts) !== 3) {
            return null;
        }

        $id_user = $this->validateId($parts[0]);
        $id_material = $this->validateId($parts[1]);
        $date = $parts[2];

        if ($id_user === false ||
            $id_material === false ||
            !$this->isValidDate($date)) {
            return null;
        }

        return [
            'id_user' => $id_user,
            'id_material' => $id_material,
            'date' => $date
        ];
    }

    /**
     * Validates a positive SQL INT identifier.
     *
     * @param mixed $value
     * @return int|false
     */
    private function validateId($value)
    {
        if (!is_int($value) && !is_string($value)) {
            return false;
        }

        return filter_var(
            $value,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 2147483647
                ]
            ]
        );
    }

    /**
     * Validates a control date.
     */
    private function isValidDate(string $date): bool
    {
        $parsed_date = \DateTime::createFromFormat(
            '!Y-m-d',
            $date
        );

        return $parsed_date !== false
            && $parsed_date->format('Y-m-d') === $date
            && (int) substr($date, 0, 4) >= 1000;
    }

    /**
     * Returns all controls.
     */
    public function listAll(): void
    {
        $dao = new ControlDao();

        $controls = $dao->readAll();

        $this->sendJson($controls);
    }

    /**
     * Returns a control by its composite key.
     */
    public function listOne(array $key): void
    {
        $dao = new ControlDao();

        $control = $dao->read(
            $key['id_user'],
            $key['id_material'],
            $key['date']
        );

        if ($control === null) {
            $this->sendJson(
                ['error' => 'Control not found'],
                404
            );
            return;
        }

        $this->sendJson($control);
    }

    /**
     * Creates a new control.
     */
    public function addOne(): void
    {
        $id_user = $this->validateId(
            $this->data['id_user'] ?? null
        );

        $id_material = $this->validateId(
            $this->data['id_material'] ?? null
        );

        $date = $this->data['date'] ?? null;

        if ($id_user === false ||
            $id_material === false ||
            !is_string($date) ||
            !$this->isValidDate($date)) {

            throw new \InvalidArgumentException(
                'Invalid control identifiers or date'
            );
        }

        $fields = $this->validateFields();

        $control = new Control(
            $id_user,
            $id_material,
            $date,
            $fields['report'],
            $fields['is_exceptional']
        );

        $dao = new ControlDao();

        if (!$dao->create($control)) {
            throw new \RuntimeException(
                'Control creation failed'
            );
        }

        $this->sendJson($control, 201);
    }

    /**
     * Updates an existing control.
     */
    public function updateOne(array $key): void
    {
        $dao = new ControlDao();

        $control = $dao->read(
            $key['id_user'],
            $key['id_material'],
            $key['date']
        );

        if ($control === null) {
            $this->sendJson(
                ['error' => 'Control not found'],
                404
            );
            return;
        }

        // The primary key cannot be changed.
        foreach ($key as $name => $value) {
            if (array_key_exists($name, $this->data)
                && $this->data[$name] !== $value) {

                throw new \InvalidArgumentException(
                    'The primary key cannot be changed'
                );
            }
        }

        $fields = $this->validateFields();

        $control->setReport($fields['report']);

        $control->setIsExceptional(
            $fields['is_exceptional']
        );

        if (!$dao->update($control)) {
            throw new \RuntimeException(
                'Control update failed'
            );
        }

        $this->sendJson($control);
    }

    /**
     * Deletes an existing control.
     */
    public function deleteOne(array $key): void
    {
        $dao = new ControlDao();

        $control = $dao->read(
            $key['id_user'],
            $key['id_material'],
            $key['date']
        );

        if ($control === null) {
            $this->sendJson(
                ['error' => 'Control not found'],
                404
            );
            return;
        }

        if (!$dao->delete(
            $key['id_user'],
            $key['id_material'],
            $key['date']
        )) {
            throw new \RuntimeException(
                'Control deletion failed'
            );
        }

        http_response_code(204);
    }

    /**
     * Validates editable control fields.
     */
    private function validateFields(): array
    {
        $report = $this->data['report'] ?? null;

        $is_exceptional =
            $this->data['is_exceptional'] ?? null;

        if (!is_string($report) ||
            trim($report) === '') {

            throw new \InvalidArgumentException(
                'A report is required'
            );
        }

        if (!is_bool($is_exceptional)) {

            throw new \InvalidArgumentException(
                'is_exceptional must be a boolean'
            );
        }

        return [
            'report' => trim($report),
            'is_exceptional' => $is_exceptional
        ];
    }

    /**
     * Handles database errors.
     */
    private function handleDatabaseError(
        PDOException $error
    ): void {

        $code = (int) ($error->errorInfo[1] ?? 0);

        switch ($code) {

            case 1062:
                $this->sendJson(
                    ['error' => 'Control already exists'],
                    409
                );
                break;

            case 1452:
                $this->sendJson(
                    ['error' => 'Invalid user or material'],
                    400
                );
                break;

            default:
                error_log($error->getMessage());

                $this->sendJson(
                    ['error' => 'Database error'],
                    500
                );
                break;
        }
    }

    /**
     * Sends an HTTP JSON response.
     */
    private function sendJson(
        $data,
        int $status = 200
    ): void {

        $json = json_encode($data);

        if ($json === false) {
            $status = 500;
            $json = '{"error":"JSON encoding failed"}';
        }

        http_response_code($status);

        header(
            'Content-Type: application/json; charset=utf-8'
        );

        echo $json;
    }
}
