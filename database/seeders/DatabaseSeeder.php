<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $this->call(UsuariosDemoSeeder::class);
  $id = DB::table('proveedor')->where('razon_social','Distribuidora Central')->value('id_proveedor');
  if (! $id) $id = DB::table('proveedor')->insertGetId(['razon_social'=>'Distribuidora Central','rfc'=>'XAXX010101000','direccion'=>'Sin especificar','telefono'=>'Sin especificar','estado'=>1]);
  foreach (['Leche'=>28, 'Frijol'=>38, 'Arroz'=>30, 'Azúcar'=>32, 'Aceite'=>45, 'Sal'=>18, 'Café'=>75, 'Harina'=>25, 'Pasta'=>19, 'Atún'=>29, 'Avena'=>36, 'Lentejas'=>32, 'Galletas'=>24, 'Cereal'=>55, 'Salsa de tomate'=>22, 'Mayonesa'=>39, 'Mermelada'=>48, 'Pan de caja'=>49, 'Papel higiénico'=>65, 'Jabón de tocador'=>18, 'Detergente'=>52] as $nombre=>$precio) if (! DB::table('producto')->where('nombre', $nombre)->exists()) DB::table('producto')->insert(['nombre'=>$nombre,'precio'=>$precio,'existencias'=>30,'estado'=>1,'id_proveedor'=>$id,'u_medida'=>'pieza']);
  foreach (['Miguel','Raúl','Ivan','Ian','Ana','Rubén','María','Luis','Carlos','Sofía','Laura','Daniel','Valeria','Jorge','Lucía'] as $nombre) if (! DB::table('cliente')->where('nombre',$nombre)->exists()) DB::table('cliente')->insert(['nombre'=>$nombre,'estado'=>1]);
 }
}
