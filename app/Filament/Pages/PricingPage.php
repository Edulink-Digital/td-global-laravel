<?php

namespace App\Filament\Pages;

use App\Filament\Support\ContentPage;
use App\Filament\Support\Fields;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class PricingPage extends ContentPage
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Container package & rates';

    protected static ?string $title = 'Container package, rates & transport estimate';

    protected static ?string $slug = 'pricing';

    protected static ?string $previewUrl = '/pricing';

    protected static ?string $intro = 'Container prices are for staff only and never appear on the website. The container names, weights and package details do, on the Home and What’s included pages. The transport estimate on the Get Quote page uses the numbers in the Transport sections.';

    protected static function files(): array
    {
        return ['containers' => null, 'transport' => null];
    }

    protected function fields(): array
    {
        $lines = fn (string $name, string $label) => Repeater::make('containers.'.$name)->label($label)->simple(TextInput::make('text')->required()->maxLength(400))->addActionLabel('Add a line')->reorderable();

        $money = fn (string $name, string $label) => TextInput::make($name)->label($label)->numeric()->minValue(0)->prefix('Nu.');
        $places = array_combine(content('transport.places'), content('transport.places'));

        return [
            Section::make('Container rates')->description('Prices here are your own reference for writing quotes. Visitors never see them.')->schema([
                Repeater::make('containers.sizes')->hiddenLabel()->collapsible()->addActionLabel('Add a container size')
                    ->itemLabel(fn (array $state) => $state['name'] ?? 'Container')
                    ->columns(2)->schema([
                        Fields::text('key', 'Short code', 'Such as 20 or 40. Each size needs its own.', true),
                        Fields::text('name', 'Name shown', null, true),
                        Repeater::make('bands')->label('Weight bands, lightest first')->columns(3)->reorderable()->addActionLabel('Add a band')->columnSpanFull()->schema([
                            Fields::text('label', 'Weight as shown', 'Like 0 – 17 MT.', true),
                            TextInput::make('upTo')->label('Up to (tonnes)')->numeric()->minValue(0)->required(),
                            TextInput::make('price')->label('Price')->numeric()->minValue(0)->required()->prefix('Nu.'),
                        ]),
                    ]),
                TextInput::make('containers.detentionPerNight')->label('Vehicle detention per night')->numeric()->minValue(0)->required()->prefix('Nu.'),
            ]),
            Section::make('Transport estimate: rates')->description('Rough figure = starting charge + tonnes × km × rate. Leave a rate empty and visitors see "Contact us" instead of a figure.')->schema([
                Repeater::make('transport.loads')->hiddenLabel()->columns(3)->reorderable()->addActionLabel('Add a load type')
                    ->itemLabel(fn (array $state) => $state['name'] ?? 'Load type')->schema([
                        Fields::text('key', 'Short code', 'Such as truck. Each needs its own.', true),
                        Fields::text('name', 'Name shown', null, true),
                        $money('base', 'Starting charge (also the minimum)'),
                        $money('hillRate', 'Bhutan road, per tonne per km'),
                        $money('plainRate', 'Indian road, per tonne per km'),
                        TextInput::make('maxKg')->label('Heaviest load (kg)')->numeric()->minValue(0),
                    ]),
                TextInput::make('transport.spread')->label('Range shown either side')->numeric()->minValue(0)->maxValue(50)->required()->suffix('%'),
            ]),
            Section::make('Transport estimate: distances')->collapsible()->collapsed()->schema([
                Repeater::make('transport.indiaRoutes')->label('Routes from India')->columns(3)->reorderable()->addActionLabel('Add a route')->schema([
                    Fields::text('from', 'From', null, true),
                    Select::make('to')->label('To')->options($places)->required(),
                    TextInput::make('km')->label('Distance (km)')->numeric()->integer()->minValue(1)->required(),
                ]),
                Repeater::make('transport.roads')->label('Road stretches in Bhutan')->helperText('The shortest way between two places is added up from these.')->columns(4)->addActionLabel('Add a stretch')->schema([
                    Fields::text('from', 'From', null, true),
                    Fields::text('to', 'To', null, true),
                    TextInput::make('km')->label('Distance (km)')->numeric()->integer()->minValue(1)->required(),
                    Toggle::make('plain')->label('Through India')->inline(false),
                ]),
            ]),
            Section::make('Package details')->collapsible()->schema([
                $lines('included', 'Included'),
                $lines('excluded', 'Not included'),
                $lines('terms', 'Terms and conditions'),
                $lines('documents', 'Documents needed'),
            ]),
        ];
    }
}
