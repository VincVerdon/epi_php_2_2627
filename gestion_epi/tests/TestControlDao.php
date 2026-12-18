
<?php



// Use the same working directory as the web application.
chdir(__DIR__ . '/../www');

require_once __DIR__ . '/../model/Control.php';
require_once __DIR__ . '/../dao/Connection.php';
require_once __DIR__ . '/../dao/Dao.php';
require_once __DIR__ . '/../dao/ControlDao.php';

use dao\ControlDao;
use model\Control;
use dao\Connection;


$dao = new ControlDao();

// Ensure that tests run on the test database.
$pdo = Connection::getConnection();

if ($pdo->query('SELECT DATABASE()')->fetchColumn()
    !== 'epi_control_test') {
    exit("ERROR: Wrong database\n");
}

// Test data
$id_user = 1;
$id_material = 10;
$date = '2026-12-20';

// Ensure that the test control does not already exist.
if ($dao->read($id_user, $id_material, $date) !== null) {
    exit("ERROR: Test control already exists\n");
}

try {
    $pdo->beginTransaction();

    // TEST CREATE
    echo "=== TEST CREATE ===" . PHP_EOL;

    $control = new Control(
        $id_user,
        $id_material,
        $date,
        'Initial test report',
        false
    );

    $dao->create($control);

    $saved_control = $dao->read(
        $id_user,
        $id_material,
        $date
    );

    if ($saved_control === null ||
        $saved_control->getReport() !== 'Initial test report' ||
        $saved_control->getIsExceptional() !== false) {
        throw new RuntimeException("CREATE FAILED");
    }

    echo "CREATE OK" . PHP_EOL;
    echo json_encode($saved_control, JSON_PRETTY_PRINT);
    echo PHP_EOL;

    // TEST UPDATE
    echo PHP_EOL . "=== TEST UPDATE ===" . PHP_EOL;

    $saved_control->setReport('Updated test report');
    $saved_control->setIsExceptional(true);

    $dao->update($saved_control);

    $updated_control = $dao->read(
        $id_user,
        $id_material,
        $date
    );

    if ($updated_control === null ||
        $updated_control->getReport() !== 'Updated test report' ||
        $updated_control->getIsExceptional() !== true) {
        throw new RuntimeException("UPDATE FAILED");
    }

    echo "UPDATE OK" . PHP_EOL;
    echo json_encode($updated_control, JSON_PRETTY_PRINT);
    echo PHP_EOL;

    // TEST DELETE
    echo PHP_EOL . "=== TEST DELETE ===" . PHP_EOL;

    $dao->delete($id_user, $id_material, $date);

    if ($dao->read($id_user, $id_material, $date) !== null) {
        throw new RuntimeException("DELETE FAILED");
    }

    echo "DELETE OK" . PHP_EOL;

    echo PHP_EOL . "ALL WRITE TESTS PASSED" . PHP_EOL;

} catch (\Throwable $error) {

    echo "ERROR: " . $error->getMessage() . PHP_EOL;
    exit(1);

} finally {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}


/**
 * Test Read and ReadAll


*echo "=== READ ALL ===" . PHP_EOL;

*$controls = $dao->readAll();

*foreach ($controls as $control) {
 *   echo json_encode($control) . PHP_EOL;
*}

*echo PHP_EOL . "=== READ ONE ===" . PHP_EOL;

*$control = $dao->read(1, 10, '2026-12-18');

*if ($control !== null) {
    *echo json_encode(
   *     $control,
  *      JSON_PRETTY_PRINT
 *   ) . PHP_EOL;
*} else {
 *   echo "Control not found" . PHP_EOL;
*}
 */