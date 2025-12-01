<?php

namespace Database\Factories;

use App\Models\BienComponente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BienComponente>
 */
class BienComponenteFactory extends Factory
{
    protected $model = BienComponente::class;
    public function definition()
    {
        $fechaInicio = $this->faker->dateTimeBetween('-5 year', 'now');
        $fechaFin = $this->faker->boolean(30)
            ? null
            : $this->faker->dateTimeBetween($fechaInicio, 'now');

        return [
            'ID_BIEN' => $this->faker->numberBetween(1, 50),
            'ID_COMPONENTE' => $this->faker->numberBetween(1, 50),
            'FECHA_INICIO' => $fechaInicio,
            'FECHA_FIN' => $fechaFin,
            'OBSERVACIONES' => $this->faker->text()
        ];
    }
}
