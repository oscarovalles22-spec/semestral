<?php

namespace App\Filament\Resources\Libros\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class LibroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->required(),
                TextInput::make('autor')
                    ->required(),
                Select::make('editorial')
                ->options([
                'alfa' => 'Alfa',
                'esfinge' => 'Esfinge',
                'santillana' => 'Santillana',
                ]),
                FileUpload::make('portada')
                ->required(),
                DatePicker::make('fecha_publicacion')
                    ->required(),

            ]);
    }
}
