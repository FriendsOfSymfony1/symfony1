<?php

/*
 * This file is part of the symfony package.
 * (c) Fabien Potencier <fabien.potencier@symfony-project.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

require_once __DIR__.'/../../bootstrap/unit.php';

$t = new lime_test(21);

// __construct()
$t->diag('__construct()');

$def = new sfServiceDefinition('stdClass');
$t->is($def->getClass(), 'stdClass', '__construct() takes the class name as its first argument');

$def = new sfServiceDefinition('stdClass', ['foo']);
$t->is($def->getArguments(), ['foo'], '__construct() takes an optional array of arguments as its second argument');

// ->setConstructor() ->getConstructor()
$t->diag('->setConstructor() ->getConstructor()');
$def = new sfServiceDefinition('stdClass');
$t->ok($def->setConstructor('foo') === $def, '->setConstructor() implements a fluent interface');
$t->is($def->getConstructor(), 'foo', '->getConstructor() returns the constructor name');

// ->setClass() ->getClass()
$t->diag('->setClass() ->getClass()');
$def = new sfServiceDefinition('stdClass');
$t->ok($def->setClass('foo') === $def, '->setClass() implements a fluent interface');
$t->is($def->getClass(), 'foo', '->getClass() returns the class name');

// ->setArguments() ->getArguments() ->addArgument()
$t->diag('->setArguments() ->getArguments() ->addArgument()');
$def = new sfServiceDefinition('stdClass');
$t->ok($def->setArguments(['foo']) === $def, '->setArguments() implements a fluent interface');
$t->is($def->getArguments(), ['foo'], '->getArguments() returns the arguments');
$t->ok($def->addArgument('bar') === $def, '->addArgument() implements a fluent interface');
$t->is($def->getArguments(), ['foo', 'bar'], '->addArgument() adds an argument');

// ->setMethodCalls() ->getMethodCalls() ->addMethodCall()
$t->diag('->setMethodCalls() ->getMethodCalls() ->addMethodCall()');
$def = new sfServiceDefinition('stdClass');
$t->ok($def->setMethodCalls([['foo', ['foo']]]) === $def, '->setMethodCalls() implements a fluent interface');
$t->is($def->getMethodCalls(), [['foo', ['foo']]], '->getMethodCalls() returns the methods to call');
$t->ok($def->addMethodCall('bar', ['bar']) === $def, '->addMethodCall() implements a fluent interface');
$t->is($def->getMethodCalls(), [['foo', ['foo']], ['bar', ['bar']]], '->addMethodCall() adds a method to call');

// ->setFile() ->getFile()
$t->diag('->setFile() ->getFile()');
$def = new sfServiceDefinition('stdClass');
$t->ok($def->setFile('foo') === $def, '->setFile() implements a fluent interface');
$t->is($def->getFile(), 'foo', '->getFile() returns the file to include');

// ->setShared() ->isShared()
$t->diag('->setShared() ->isShared()');
$def = new sfServiceDefinition('stdClass');
$t->is($def->isShared(), true, '->isShared() returns true by default');
$t->ok($def->setShared(false) === $def, '->setShared() implements a fluent interface');
$t->is($def->isShared(), false, '->isShared() returns false if the instance must not be shared');

// ->setConfigurator() ->getConfigurator()
$t->diag('->setConfigurator() ->getConfigurator()');
$def = new sfServiceDefinition('stdClass');
$t->ok($def->setConfigurator('foo') === $def, '->setConfigurator() implements a fluent interface');
$t->is($def->getConfigurator(), 'foo', '->getConfigurator() returns the configurator');
