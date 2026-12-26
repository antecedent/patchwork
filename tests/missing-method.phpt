--TEST--
Reject redefinition of a missing method on an already defined type

--FILE--
<?php

require __DIR__ . '/../Patchwork.php';
require __DIR__ . '/includes/TestUtils.php';
require __DIR__ . '/includes/Inheritance.php';
require __DIR__ . '/includes/Traits.php';

// getBar() belongs to a subclass of FooObject, not to FooObject itself.
$subjects = ['FooObject::getBar', [BarObject::class, 'missingMethod'], 'FooTrait::missingMethod'];
foreach ($subjects as $subject) {
    expectException(Patchwork\Exceptions\MethodNotDefined::class, function () use ($subject) {
        Patchwork\redefine($subject, Patchwork\always(null));
    });
}

?>
===DONE===

--EXPECT--
===DONE===
