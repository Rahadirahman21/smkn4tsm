<?php

namespace App\Filament\Resources\Profils\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfilsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('sejarah')->required(),
                Textarea::make('visi')->required(),
                Textarea::make('misi')->required(),
            ]);
    }
}
