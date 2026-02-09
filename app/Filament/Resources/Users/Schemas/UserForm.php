<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\City;
use App\Models\State;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Collection;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        ->components([ // Aquí es donde comienza la lista de componentes del esquema principal
            Section::make('Personal Info')
                ->description('Prevent abuse by limiting the number of requests per period')
                ->columns(3)
                ->schema([ // Dentro de un Section, pasas el array directamente
                    TextInput::make('name')
                        ->required(),
                    TextInput::make('email')
                        ->label('Email address')
                        ->email()
                        ->required(),
                    DateTimePicker::make('email_verified_at'),
                    TextInput::make('password')
                        ->password()
                        ->hiddenOn('edit')
                        ->required(),
                ]),
                Section::make('Address info')
                ->description('Prevent abuse by limiting the number of requests per period')
                ->columns(3)
                ->schema([ // Dentro de un Section, pasas el array directamente
                    Select::make('country_id')
                    ->relationship(name: 'country', titleAttribute:'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function(Set $set) {
                        $set('state_id', null);
                        $set('city_id', null);
                    } )
                    ->required(),

                    Select::make('state_id')
                    ->options(fn (Get $get): Collection => State::query()
                    ->where('country_id', $get('country_id'))
                    ->pluck('name', 'id') // Esto convierte la consulta en una colección id => nombre
                    )
                    ->searchable()
                    ->live()
                    ->preload()
                    ->required(),

                    Select::make('city_id')
                    ->options(fn (Get $get): Collection => City::query()
                    ->where('state_id', $get('state_id'))
                    ->pluck('name', 'id') // Esto convierte la consulta en una colección id => nombre
                    )
                    ->searchable()
                    ->preload() 
                    ->required(),

                    TextInput::make('address')
                    ->required(),

                    TextInput::make('postal_code')
                    ->required()
                ]), // Cierre del array y del schema de la Sección // Cierre del array y del schema de la Sección
        ]); // Cierre del array y del método components del Esquema
    }
}
