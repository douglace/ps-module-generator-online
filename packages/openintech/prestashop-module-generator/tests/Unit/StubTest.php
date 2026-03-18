<?php

use OpenInTech\PrestashopModuleGenerator\Stub;

it('creates a stub with fluent interface', function () {
    $stub = new Stub();
    $result = $stub
        ->setFrom('/path/to/template.stub')
        ->setTo('/path/to/output')
        ->setName('MyFile')
        ->setExt('php')
        ->setReplaces(['key' => 'value'])
        ->setConditions(['hasFeature' => true]);

    expect($result)->toBeInstanceOf(Stub::class);
    expect($stub->getFrom())->toBe('/path/to/template.stub');
    expect($stub->getTo())->toBe('/path/to/output');
    expect($stub->getName())->toBe('MyFile');
    expect($stub->getExt())->toBe('php');
    expect($stub->getReplaces())->toBe(['key' => 'value']);
    expect($stub->getConditions())->toBe(['hasFeature' => true]);
});

it('defaults canGenerate to true', function () {
    $stub = new Stub();
    expect($stub->canGenerate())->toBeTrue();
});

it('can disable generation', function () {
    $stub = new Stub();
    $stub->setCanGenerate(false);
    expect($stub->canGenerate())->toBeFalse();
});

it('defaults extension to php', function () {
    $stub = new Stub();
    expect($stub->getExt())->toBe('php');
});

it('adds individual replaces', function () {
    $stub = new Stub();
    $stub->addReplace('key1', 'value1');
    $stub->addReplace('key2', 'value2');

    expect($stub->getReplaces())->toBe([
        'key1' => 'value1',
        'key2' => 'value2',
    ]);
});

it('adds individual conditions', function () {
    $stub = new Stub();
    $stub->addCondition('hasEntity', 'true');
    $stub->addCondition('hasHook', 'false');

    expect($stub->getConditions())->toBe([
        'hasEntity' => 'true',
        'hasHook' => 'false',
    ]);
});
