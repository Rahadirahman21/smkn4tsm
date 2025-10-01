<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BeritasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('foto')->required()->disk('public')
               ->directory('poto'),
               Textarea::make('detail')->required(),
               DatePicker::make('tanggal')->required(),
            ]);
    }
}
