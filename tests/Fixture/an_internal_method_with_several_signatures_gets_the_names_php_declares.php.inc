<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run(\PDO $pdo, \PDOStatement $statement, string $query, string $class)
{
    $pdo->query($query, 2);
    $pdo->query($query, 8, $class, []);
    $statement->fetchAll(2);
    $statement->fetchAll(8, $class, []);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run(\PDO $pdo, \PDOStatement $statement, string $query, string $class)
{
    $pdo->query(query: $query, fetchMode: 2);
    $pdo->query($query, 8, $class, []);
    $statement->fetchAll(2);
    $statement->fetchAll(8, $class, []);
}

?>
