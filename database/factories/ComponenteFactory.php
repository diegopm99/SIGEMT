<?php

namespace Database\Factories;

use App\Models\Componente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Componente>
 */
class ComponenteFactory extends Factory
{
    protected $model = Componente::class;
    public function definition()
    {
        $tipos = ['RAM', 'SSD', 'HDD', 'Procesador', 'GPU', 'Placa base', 'Fuente de poder'];
        $marcas = ['HP', 'Kingston', 'Crucial', 'Intel', 'Ryzen'];
        $estados = ['operativo', 'obsoleto'];
        return [
            'TIPO' => $this->faker->randomElement($tipos),
            'MARCA' => $this->faker->randomElement($marcas),
            'MODELO' => $this->faker->regexify('[A-Z]{2}-[0-9]{4}'),
            'NUM_SERIE' => $this->faker->unique()->regexify('[A-Z]{5}[0-4]{3}'),
            'ESTADO' => $this->faker->randomElement($estados),
            'OBSERVACIONES' => $this->faker->text()
        ];
    }
}
