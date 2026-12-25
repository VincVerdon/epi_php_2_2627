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

    } elseif ($this->method === 'GET'
        && $this->action === 'update') {

        $this->updateForm();

    } elseif ($this->method === 'POST'
        && $this->action === 'update') {

        $this->updateProcessing();

    } else {

        $this->error404();
    }
}



    /**
     * Displays all controls.
     */
   
/**
 * Displays filtered and paginated controls.
 */
public function listAll(): void
{
    $filters = [];
    $error = '';

    // Validate identifiers.

    foreach (['id_material', 'id_user'] as $field) {

        $value = $_GET[$field] ?? '';

        if ($value === '') {
            continue;
        }

        $id = is_string($value)
            ? filter_var(
                $value,
                FILTER_VALIDATE_INT,
                ['options' => [
                    'min_range' => 1,
                    'max_range' => 2147483647
                ]]
            )
            : false;

        if ($id === false) {

            $error = 'Identifiant invalide.';

        } else {

            $filters[$field] = $id;
        }
    }

    // Validate control type.

    $type = $_GET['is_exceptional'] ?? '';

    if ($type !== '') {

        if (in_array($type, ['0', '1'], true)) {

            $filters['is_exceptional'] =
                $type === '1';

        } else {

            $error = 'Type de contrôle invalide.';
        }
    }

    // Validate date filters.

    foreach (['date_start', 'date_end'] as $field) {

        $date = $_GET[$field] ?? '';

        if ($date === '') {
            continue;
        }

        if (
            is_string($date)
            && $this->isValidDate($date)
        ) {

            $filters[$field] = $date;

        } else {

            $error = 'Date de recherche invalide.';
        }
    }

    // Validate the date interval.

    if (
        isset($filters['date_start'])
        && isset($filters['date_end'])
        && $filters['date_start']
            > $filters['date_end']
    ) {

        $error =
            'La date de début doit précéder '
            . 'ou être égale à la date de fin.';
    }

    // Validate report search.

    $report = $_GET['report'] ?? '';

    if (!is_string($report)) {

        $error = 'Recherche invalide.';

    } elseif (strlen($report) > 255) {

        $error = 'Mot-clé trop long.';

    } elseif (trim($report) !== '') {

        $filters['report'] = trim($report);
    }

    // Validate pagination.

    $page_value = $_GET['page'] ?? '1';

    $page = is_string($page_value)
        ? filter_var(
            $page_value,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        )
        : false;

    if ($page === false) {
        $page = 1;
    }

    $limit = 5;

    $dao = new ControlDao();

    $statistics = $dao->getStatistics();

    if ($error !== '') {

        http_response_code(400);

        $controls_list = [];
        $total_results = 0;
        $total_pages = 1;
        $page = 1;

    } else {

        $total_results =
            $dao->countFiltered($filters);

        $total_pages = max(
            1,
            (int) ceil($total_results / $limit)
        );

        $page = min($page, $total_pages);

        $offset = ($page - 1) * $limit;

        $controls_list = $dao->search(
            $filters,
            $limit,
            $offset
        );
    }

    $view = new ControlView();

    $view->listAll(
        $controls_list,
        $statistics,
        $filters,
        $page,
        $total_pages,
        $total_results,
        $limit,
        $error
    );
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


/**
 * Retrieves a control using the composite key
 * provided in the URL.
 *
 * @return Control|null The selected control.
 */
private function getControlFromKey(): ?Control
{
    $key = $_GET['key'] ?? '';

    if (!is_string($key)) {
        return null;
    }

    $identifiers = $this->parseKey($key);

    if ($identifiers === null) {
        return null;
    }

    $dao = new ControlDao();

    return $dao->read(
        $identifiers['id_user'],
        $identifiers['id_material'],
        $identifiers['date']
    );
}


/**
 * Displays the control update form.
 *
 * @param array $data Previously submitted values.
 * @param string $error Validation error message.
 */
public function updateForm(
    array $data = [],
    string $error = ''
): void
{
    $control = $this->getControlFromKey();

    if ($control === null) {

        $this->error404();

        return;
    }

    if (empty($_SESSION['control_csrf'])) {

        $_SESSION['control_csrf'] =
            bin2hex(random_bytes(32));
    }

    $view = new ControlView();

    $view->updateForm(
        $control,
        $data,
        $error,
        $_SESSION['control_csrf']
    );
}

/**
 * Validates and updates an existing control.
 */
public function updateProcessing(): void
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

        $this->updateForm(
            [],
            'Requête non autorisée.'
        );

        return;
    }

    // Retrieve the existing control.

    $control = $this->getControlFromKey();

    if ($control === null) {

        $this->error404();

        return;
    }

    // Retrieve submitted values.

    $data = [
        'report' => $_POST['report'] ?? '',
        'is_exceptional' =>
            $_POST['is_exceptional'] ?? ''
    ];

    // Validate submitted field types.

    foreach ($data as $value) {

        if (!is_string($value)) {

            http_response_code(400);

            $this->updateForm(
                [],
                'Format des données invalide.'
            );

            return;
        }
    }

    // Validate the report.

    $report = trim($data['report']);

    if ($report === '') {

        $this->updateForm(
            $data,
            'Le rapport est obligatoire.'
        );

        return;
    }

    if (strlen($report) > 65535) {

        $this->updateForm(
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

        $this->updateForm(
            $data,
            'Type de contrôle invalide.'
        );

        return;
    }

    // Update the Control object.

    $control->setReport($report);

    $control->setIsExceptional(
        $data['is_exceptional'] === '1'
    );

    // Save modifications in the database.

    try {

        $dao = new ControlDao();

        if (!$dao->update($control)) {

            $this->updateForm(
                $data,
                'Impossible de modifier le contrôle.'
            );

            return;
        }

    } catch (PDOException $error) {

        error_log($error->getMessage());

        http_response_code(500);

        $this->updateForm(
            $data,
            'Une erreur de base de données est survenue.'
        );

        return;
    }

    // Build the composite key.

    $key = $control->getIdUser()
        . '-'
        . $control->getIdMaterial()
        . '-'
        . $control->getDate();

    // Redirect to the updated control.

    header(
        'Location: index.php?route=controls'
        . '&action=detail&key='
        . rawurlencode($key),
        true,
        303
    );

    exit;
}


/**
 * Validates an ISO date.
 */
private function isValidDate(string $date): bool
{
    if (!preg_match(
        '/^\d{4}-\d{2}-\d{2}$/D',
        $date
    )) {
        return false;
    }

    $parts = explode('-', $date);

    return (int) $parts[0] >= 1000
        && checkdate(
            (int) $parts[1],
            (int) $parts[2],
            (int) $parts[0]
        );
}


}

