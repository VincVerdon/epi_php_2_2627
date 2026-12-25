<?php

namespace controller;

use dao\ControlDao;
use view\ControlView;
use view\DefaultView;
use model\Control;
use PDOException;

/**
 * Controller for material controls.
 */
class ControlCtrl extends Controller
{
    
    public function __construct()
    {
        parent::__construct();

        if ($this->method === 'GET'
            && $this->action === '') {

            $this->listAll();

        } elseif ($this->method === 'GET'
            && $this->action === 'detail') {

            $this->listOne();

        } elseif ($this->method === 'GET'
            && $this->action === 'add') {

            $this->addForm();

        } elseif ($this->method === 'POST'
            && $this->action === 'add') {

            $this->addProcessing();

        } else {

            $this->error404();
        }
    }


    /**
     * Displays all controls.
     */
    public function listAll(): void
    {
        $dao = new ControlDao();

        $controls_list = $dao->readAll();

        $view = new ControlView();

        $view->listAll($controls_list);
    }

    /**
     * Parses and validates a composite key.
     */
    private function parseKey(string $key): ?array
    {
        $parts = explode('-', $key, 3);

        if (count($parts) !== 3) {
            return null;
        }

        $id_user = filter_var(
            $parts[0],
            FILTER_VALIDATE_INT,
            ['options' => [
                'min_range' => 1,
                'max_range' => 2147483647
            ]]
        );

        $id_material = filter_var(
            $parts[1],
            FILTER_VALIDATE_INT,
            ['options' => [
                'min_range' => 1,
                'max_range' => 2147483647
            ]]
        );

        $date = $parts[2];

        if ($id_user === false
            || $id_material === false) {
            return null;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
            return null;
        }

        $date_parts = explode('-', $date);

        if (!checkdate(
            (int) $date_parts[1],
            (int) $date_parts[2],
            (int) $date_parts[0]
        ) || (int) $date_parts[0] < 1000) {
            return null;
        }

        return [
            'id_user' => $id_user,
            'id_material' => $id_material,
            'date' => $date
        ];
    }

    /**
     * Displays one control.
     */
    public function listOne(): void
    {
        $key = $_GET['key'] ?? '';

        if (!is_string($key)) {
            $this->error404();
            return;
        }

        $identifiers = $this->parseKey($key);

        if ($identifiers === null) {
            $this->error404();
            return;
        }

        $dao = new ControlDao();

        $control = $dao->read(
            $identifiers['id_user'],
            $identifiers['id_material'],
            $identifiers['date']
        );

        if ($control === null) {
            $this->error404();
            return;
        }

        $view = new ControlView();

        $view->listOne($control);
    }

    /**
     * Displays the error page.
     */
    private function error404(): void
    {
        http_response_code(404);

        $view = new DefaultView();

        $view->error404();
    }

    /**
    * Displays the control creation form.
    *
    * @param array $data Previously submitted values.
    * @param string $error Validation error message.
    */
    public function addForm(
        array $data = [],
        string $error = ''
    ): void
    {
        if (empty($_SESSION['control_csrf'])) {

            $_SESSION['control_csrf'] =
                bin2hex(random_bytes(32));
        }

        $view = new ControlView();

        $view->addForm(
            $data,
            $error,
            $_SESSION['control_csrf']
        );
    }

    /**
    * Validates and creates a new control.
    */
    public function addProcessing(): void
    {
        // Verify the CSRF token.

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token)
            || empty($_SESSION['control_csrf'])
            || !hash_equals(
                $_SESSION['control_csrf'],
                $token
            )
        ) {
            http_response_code(403);

            $this->addForm(
                [],
                'Requête non autorisée. Veuillez réessayer.'
            );

            return;
        }

        // Retrieve submitted values.

        $data = [
            'id_user' => $_POST['id_user'] ?? '',
            'id_material' => $_POST['id_material'] ?? '',
            'date' => $_POST['date'] ?? '',
            'report' => $_POST['report'] ?? '',
            'is_exceptional' =>
                $_POST['is_exceptional'] ?? ''
        ];

        // Validate field types.

        foreach ($data as $value) {

            if (!is_string($value)) {

                http_response_code(400);

                $this->addForm(
                    [],
                    'Format des données invalide.'
                );

                return;
            }
        }

        // Validate identifiers and date.

        $key = $data['id_user']
            . '-'
            . $data['id_material']
            . '-'
            . $data['date'];

        $identifiers = $this->parseKey($key);

        if ($identifiers === null) {

            $this->addForm(
                $data,
                'Identifiants ou date invalides.'
            );

            return;
        }

        // Validate the report.

        $report = trim($data['report']);

        if ($report === '') {

            $this->addForm(
                $data,
            '   Le rapport est obligatoire.'
            );

            return;
        }

        if (strlen($report) > 65535) {

            $this->addForm(
                $data,
                'Le rapport est trop long.'
            );

            return;
        }

        // Validate the control type.

        if (!in_array(
            $data['is_exceptional'],
            ['0', '1'],
            true
        )) {

            $this->addForm(
                $data,
                'Type de contrôle invalide.'
            );

            return;
        }

        $is_exceptional =
            $data['is_exceptional'] === '1';

        // Create the Control object.

        $control = new Control(
            $identifiers['id_user'],
            $identifiers['id_material'],
            $identifiers['date'],
            $report,
            $is_exceptional
        );

        // Save the control in the database.

        try {

            $dao = new ControlDao();

            if (!$dao->create($control)) {

                $this->addForm(
                    $data,
                    'Impossible d’enregistrer le contrôle.'
                );

                return;
            }

        } catch (PDOException $error) {

            $code = (int) ($error->errorInfo[1] ?? 0);

            switch ($code) {

                case 1062:

                    $message =
                        'Ce contrôle existe déjà.';

                    break;

                case 1452:

                    $message =
                        'Le matériel ou le contrôleur '
                        . 'n’existe pas.';

                    break;

                default:

                    error_log($error->getMessage());

                    $message =
                        'Une erreur de base de données '
                        . 'est survenue.';

                    break;
            }

            $this->addForm($data, $message);

            return;
        }

        // Redirect after successful creation.

        header(
            'Location: index.php?route=controls',
            true,
            303
        );

        exit;
    }



}

