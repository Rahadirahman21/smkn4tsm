<?php

namespace App\Filament\Resources\Sarpras\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SarprasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('foto')->disk('public')->directory('poto')->required(),
                Select::make('jenis')->options([
                    'Ruang Kelas' => 'Ruang Kelas',
                    'Ruang Praktek Siswa' => 'Ruang Praktek Siswa',
                    'Ruang Penunjang' => 'Ruang Penunjang',
                ]),
                TextInput::make('nama_tempat')->required(),
            ]);
    }
}
