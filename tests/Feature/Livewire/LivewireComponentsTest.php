<?php

use Hydrat\GroguCMS\Filament\Pages\WelcomeUser;
use Hydrat\GroguCMS\Filament\Resources\MenuResource\Widgets\MenuItemTreeWidget;
use Hydrat\GroguCMS\Livewire\ContactForm;

it('resolves the package Livewire components by name', function (string $name, string $class) {
    expect(app('livewire')->new($name))->toBeInstanceOf($class);
})->with([
    ['grogu-cms.menu-item-tree-widget', MenuItemTreeWidget::class],
    ['grogu-cms.welcome-user', WelcomeUser::class],
    ['grogu-cms.contact-form', ContactForm::class],
    // Names used before 2.1.2
    ['grogu-cms::menu-item-tree-widget', MenuItemTreeWidget::class],
    ['grogu-cms::contact-form', ContactForm::class],
]);

it('resolves the menu items tree widget from its class, as Filament does', function () {
    expect(app('livewire')->new(MenuItemTreeWidget::class))->toBeInstanceOf(MenuItemTreeWidget::class);
});
