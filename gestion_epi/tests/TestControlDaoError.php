
<?php

chdir(__DIR__ . '/../www');

require_once __DIR__ . '/../model/Control.php';
require_once __DIR__ . '/../dao/Connection.php';
require_once __DIR__ . '/../dao/Dao.php';
require_once __DIR__ . '/../dao/ControlDao.php';

use dao\ControlDao;
use dao\Connection;
use model\Control;

$dao = new ControlDao();
$pdo = Connection::getConnection();

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

// Protect the production database.
if ($pdo->query('SELECT DATABASE()')->fetchColumn()
    !== 'epi_control_test') {
    exit(1);
}

/**
 * Checks that an insertion raises the expected SQL error.
 */
function testError(
    ControlDao $dao,
    Control $control,
    int $expected_code,
    string $test_name
): void {

    try {
        $dao->create($control);

    } catch (PDOException $error) {

        $error_code = (int) ($error->errorInfo[1] ?? 0);

        if ($error_code !== $expected_code) {
            throw $error;
        }

        echo $test_name . " : OK";
        echo " (SQL error " . $error_code . ")";
        echo PHP_EOL;

        return;
    }

    throw new RuntimeException(
        $test_name . " : FAILED"
    );
}

try {
    $pdo->beginTransaction();

    // Create a dedicated test control.
    $control = new Control(
        1,
        10,
        '2099-12-18',
        'Test report',
        false
    );

    $dao->create($control);

    // TEST 1: Duplicate primary key.
    testError(
        $dao,
        $control,
        1062,
        "DUPLICATE PRIMARY KEY"
    );

    // TEST 2: Unknown user.
    testError(
        $dao,
        new Control(
            999999,
            10,
            '2099-12-18',
            'Invalid user',
            false
        ),
        1452,
        "UNKNOWN USER"
    );

    // TEST 3: Unknown material.
    testError(
        $dao,
        new Control(
            1,
            999999,
            '2099-12-18',
            'Invalid material',
            false
        ),
        1452,
        "UNKNOWN MATERIAL"
    );

    // TEST 4: Unknown control.
    if ($dao->read(999999, 999999, '2099-12-18')
        !== null) {
        throw new RuntimeException(
            "UNKNOWN CONTROL : FAILED"
        );
    }

    echo "UNKNOWN CONTROL : OK" . PHP_EOL;

    echo PHP_EOL;
    echo "ALL ERROR TESTS PASSED" . PHP_EOL;

} finally {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
