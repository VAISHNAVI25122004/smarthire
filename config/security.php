<?php

return [
    // Turned off in automated tests (see phpunit.xml). Keep on in production.
    'two_factor_enforced' => filter_var(env('TWO_FACTOR_ENFORCED', true), FILTER_VALIDATE_BOOLEAN),
];
