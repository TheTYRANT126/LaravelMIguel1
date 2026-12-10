<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $this->call(UsuariosDemoSeeder::class);
  $id = DB::table('proveedor')->where('razon_social','Distribuidora Central')->value('id_proveedor');
  if (! $id) $id = DB::table('proveedor')->insertGetId(['razon_social'=>'Distribuidora Central','rfc'=>'XAXX010101000','direccion'=>'Sin especificar','telefono'=>'Sin especificar','estado'=>1]);
  foreach (['Leche'=>28, 'Frijol'=>38, 'Arroz'=>30, 'Azúcar'=>32, 'Aceite'=>45, 'Sal'=>18] as $nombre=>$precio) DB::table('producto')->updateOrInsert(['nombre'=>$nombre], ['precio'=>$precio,'existencias'=>30,'estado'=>1,'id_proveedor'=>$id,'u_medida'=>'pieza']);
  foreach (['Miguel','Raúl','Ivan','Ian','Ana'] as $nombre) if (! DB::table('cliente')->where('nombre',$nombre)->exists()) DB::table('cliente')->insert(['nombre'=>$nombre,'estado'=>1]);
 }
}
