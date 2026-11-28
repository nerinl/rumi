<?php

namespace Database\Seeders;

use App\Models\Neighborhood;
use Illuminate\Database\Seeder;

/**
 * Illustrative rent ranges per room. See docs/06-DATOS-SEMILLA.md, section 1.
 */
class NeighborhoodSeeder extends Seeder
{
    /**
     * @var list<array{name: string, rent_min: int, rent_max: int, reference: string|null}>
     */
    private const NEIGHBORHOODS = [
        ['name' => 'Centro Histórico', 'rent_min' => 3000, 'rent_max' => 5000, 'reference' => 'Cerca de plazas, museos y transporte'],
        ['name' => 'Barrio de San Miguelito', 'rent_min' => 2800, 'rent_max' => 4500, 'reference' => null],
        ['name' => 'Barrio de Tlaxcala', 'rent_min' => 2500, 'rent_max' => 4000, 'reference' => null],
        ['name' => 'Tequisquiapan', 'rent_min' => 3500, 'rent_max' => 5500, 'reference' => null],
        ['name' => 'Jardín', 'rent_min' => 3200, 'rent_max' => 5000, 'reference' => null],
        ['name' => 'Polanco', 'rent_min' => 3000, 'rent_max' => 4800, 'reference' => null],
        ['name' => 'Del Valle', 'rent_min' => 3500, 'rent_max' => 5500, 'reference' => null],
        ['name' => 'Los Filtros', 'rent_min' => 3000, 'rent_max' => 4500, 'reference' => null],
        ['name' => 'Himno Nacional', 'rent_min' => 3000, 'rent_max' => 4800, 'reference' => null],
        ['name' => 'Las Águilas', 'rent_min' => 2500, 'rent_max' => 4000, 'reference' => null],
        ['name' => 'Industrial Aviación', 'rent_min' => 2500, 'rent_max' => 4000, 'reference' => null],
        ['name' => 'Lomas 1ª Sección', 'rent_min' => 4500, 'rent_max' => 7000, 'reference' => null],
        ['name' => 'Lomas 4ª Sección', 'rent_min' => 5000, 'rent_max' => 8000, 'reference' => null],
        ['name' => 'Club de Golf La Loma', 'rent_min' => 6000, 'rent_max' => 9000, 'reference' => null],
        ['name' => 'Villa Magna', 'rent_min' => 5000, 'rent_max' => 8000, 'reference' => null],
        ['name' => 'Villa de Pozos', 'rent_min' => 2300, 'rent_max' => 3800, 'reference' => 'Cerca de la zona industrial'],
        ['name' => 'Soledad de Graciano Sánchez', 'rent_min' => 2000, 'rent_max' => 3500, 'reference' => 'Municipio conurbado'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::NEIGHBORHOODS as $neighborhood) {
            Neighborhood::create($neighborhood);
        }
    }
}
