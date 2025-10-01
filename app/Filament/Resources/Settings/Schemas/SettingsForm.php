<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('logo')->disk('public')->directory('poto')->required(),
                FileUpload::make('foto')->disk('public')->directory('poto')->required(),
                TextInput::make('nama_sekolah')->required(),
                TextInput::make('nama_kepsek')->required(),
                Textarea::make('sambutan')->required(),
            ]);
    }
}
