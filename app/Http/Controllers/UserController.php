<?php

namespace App\Http\Controllers;

use App\Models\Beritas;
use App\Models\Eskuls;
use App\Models\Guru;
use App\Models\Identitas;
use App\Models\Jurusans;
use App\Models\Profils;
use App\Models\Rombels;
use App\Models\Sarpras;
use App\Models\Settings;
use App\Models\Siswas;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $setting = Settings::all();
        $berita = Beritas::get();
        $jml_guru = Guru::count();
        $jml_jurusan = Jurusans::count();
        $jml_eskul = Eskuls::count();
        $jml_rombel = Rombels::count();
        $siswa = Siswas::all();
        return view('beranda',compact('setting','berita','jml_rombel','jml_eskul','jml_jurusan','jml_guru','siswa'));
    }
    public function profilIndex(){
        $setting = Settings::all();
        $profil = Profils::all();
        $identitas = Identitas::first();
        return view('profil',compact('setting','profil','identitas'));
    }
    public function jurusanIndex()
    {
        $setting = Settings::all();
        $jurusan = Jurusans::all();
        return view('jurusan', compact('setting','jurusan'));
    }
    public function sarprasIndex(){
        $setting = Settings::all();
         $sarpras = Sarpras::all()->groupBy('jenis');
        return view('sarpras',compact('setting','sarpras'));
    }
    public function eskulIndex(){
        $setting = Settings::all();
        $eskul = Eskuls::all();
        return view('eskul',compact('setting','eskul'));
    }
    public function rombelIndex(){
        $setting = Settings::all();
        $rombels = Rombels::all()->groupBy('jurusan');
        return view('rombel',compact('setting','rombels'));
    }
    public function guruIndex()
    {
        $setting = Settings::all();
        $gurus = Guru::all()->groupBy('jabatan'); 

        return view('guru', compact('setting','gurus'));
    }
}
