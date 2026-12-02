<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Http\Controllers\Admin\ProfesionalController;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   /**
    * Seed the application's database.
    *
    * @return void
    */
   public function run()
   {
     
     
      $this->call(ProvinciasSeeder::class);
      $this->call(LocalidadesSeeder::class);
      $this->call(InstitucionesSeeder::class);
      $this->call(TiposConvenioSeeder::class);
      //$this->call(ConveniosSeeder::class);
      $this->call(EspecialidadesSeeder::class);
      $this->call(Estados_cirugiasSeeder::class);
       $this->call(ProfesionalesSeeder::class);
       $this->call(UsersSeeder::class);
   }
}
