<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function hamachi($a, $value) {}

function run($a)
{
    hamachi($a, "");
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function hamachi($a, $value) {}

function run($a)
{
    hamachi(a: $a, value: "");
}

?>
