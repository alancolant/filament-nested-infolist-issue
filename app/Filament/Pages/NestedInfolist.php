<?php

namespace App\Filament\Pages;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class NestedInfolist extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    public static function getNavigationLabel(): string
    {
        return 'Nested infolist (issue)';
    }

    public function getTitle(): string
    {
        return 'Nested infolist (issue)';
    }

    protected string $view = 'filament.pages.nested-infolist';

    public function infolist(Schema $schema): Schema
    {
        return $schema->constantState([
            'page' => [
                'block' => [
                    'configuration' => [
                        'content' => 'Block configuration content',
                    ],
                ],
            ],
        ])->components(fn(Schema $schema) => [
            Text::make('Correct logic (Fails)')->size(TextSize::Large),
            Text::make(json_encode($schema->getConstantState())),
            Section::make('Page')
                ->statePath('page')
                ->schema([
                    Section::make('Block')
                        ->statePath('block')
                        ->schema([
                            KeyValueEntry::make('configuration'),
                        ]),
                ]),
        ]);
    }

    public function wrongInfolistThatWork(Schema $schema): Schema
    {
        return $schema->constantState([
//            'page' => [
            'block' => [
                'configuration' => [
                    'content' => 'Block configuration content',
                ],
            ],
//            ],
        ])->components([
            Text::make('Incorrect logic (Works)')->size(TextSize::Large),
            Text::make(json_encode($schema->getConstantState())),

            Section::make('Page')
                ->statePath('page')
                ->schema([
                    Section::make('Block')
                        ->statePath('block')
                        ->schema([
                            KeyValueEntry::make('configuration'),
                        ]),
                ]),
        ]);
    }
}
