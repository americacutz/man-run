<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\Jugador;
use App\Model\Tipojugador;
use App\Model\Record;
use App\Model\Sala;
use App\Model\Amigo;
use App\Model\Usuario;
use Faker\Factory as Faker;



class DbUpController extends Controller{
	public function record(){
            
		$faker=Faker::create();
		for($i=1;$i<=5;$i++){

		$jugadores=Jugador::all();
		$usuarios=Usuario::all();


	
			$record=new Record();
			$record->record=$faker->numberBetween(1,1000);
			$record->idjugador=$jugadores->random()->idjugador;
			$record->idusuario=$usuarios->random()->idusuario;
			$record->save();

		}
	}

	public function Amigo(){
            
		$faker=Faker::create();
		for($i=1;$i<=5;$i++){

			
			$amigo=new Amigo();
			$amigo->nombre=$faker->name.' '.$faker->lastname;
			$amigo->save();

		}
	}
	
	public function Sala(){
            
		$faker=Faker::create();
		for($i=1;$i<=5;$i++){
		 

			
			$sala=new Sala();
			$sala->nomsala=$faker->name.' '.$faker->lastname;
			$sala->save();


			//$records->nombre=$faker->name.''.$faker->lastname;
			//$users->id=$faker->regexify('(0-5)');
			//$users->email=$faker->unique()->safeEmail;
			//$users->password='$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm';

		}
	}
	
	public function personal(){
		$faker = Faker::create();

		$sucursales=Sucursal::all();

		for($i=1;$i<=5;$i++){
			$personal=new Personal();
			$personal->nombre=$faker->name.' '.$faker->lastname;
			$personal->curp=$faker->regexify('([A-Z0-9]){10}');
			$personal->foto='';
			$personal->idsucursal=$sucursales->random()->idsucursal;
			$personal->save();
		}
	}

	public function jugador(){
		$faker = Faker::create();

		$tiposjugadores=Tipojugador::all();

		for($i=1;$i<=5;$i++){
			$jugador=new Jugador();
			$jugador->nombre=$faker->name.' '.$faker->lastname;
			$jugador->foto='';
			$jugador->idtipojugador=$tiposjugadores->random()->idtipojugador;
			$jugador->save();
		}
	}
}