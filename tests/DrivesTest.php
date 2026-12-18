<?php

declare(strict_types=1);

use Livewire\Livewire;
use RobertStanciu\Wireless\Facades\Wireless;
use RobertStanciu\Wireless\Tests\Fixtures\SelfAware;

it('tells a driven component it is driven, from its mount on', function () {
    Wireless::run(SelfAware::class, function ($component) {
        expect($component->get('drivenAtMount'))->toBeTrue()
            ->and($component->call('driven')->returned())->toBeTrue();
    });
});

it('stops answering for the component once its cycle is finished', function () {
    $driver = Wireless::component(SelfAware::class)->mount();
    $component = $driver->instance();

    $driver->finish();

    expect(Wireless::drives($component))->toBeFalse();
});

it('does not claim a component another driver has mounted', function () {
    Wireless::run(SelfAware::class, function () {
        expect(Wireless::drives(new SelfAware))->toBeFalse();
    });
});

it('does not claim a component mounted by a request', function () {
    Livewire::test(SelfAware::class)->assertSet('drivenAtMount', false);
});
