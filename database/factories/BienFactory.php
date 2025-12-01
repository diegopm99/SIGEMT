<?php

namespace Database\Factories;

use App\Models\Bien;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bien>
 */
class BienFactory extends Factory
{
    protected $model = Bien::class;

    public function definition()
    {
        $categorias = ['equipo', 'periferico'];
        $tipos = ['pc', 'laptop', 'impresora', 'monitor', 'teclado', 'mouse'];
        $marcas = ['HP', 'Dell', 'Lenovo', 'Samsung', 'Acer'];
        $estados = ['activo', 'dado de baja', 'en mantenimiento'];
        $dependencias = ['000506', '000507', '000508', '000509', '000510', '000511', '000512'];
        return [
            'CODIGO_PAT' => $this->faker->unique()->randomNumber(6, true),
            'CATEGORIA' => $this->faker->randomElement($categorias),
            'TIPO' => $this->faker->randomElement($tipos),
            'MARCA' => $this->faker->randomElement($marcas),
            'MODELO' => $this->faker->regexify('[A-Z]{2}-[0-9]{4}'),
            'NUM_SERIE' => $this->faker->regexify('[A-Z]{5}[0-4]{3}'),
            'ESTADO' => $this->faker->randomElement($estados),
            'FECHA_INGRESO' => $this->faker->dateTime(),
            'DEPCODIGO' => $this->faker->randomElement($dependencias),
            'OBSERVACIONES' => $this->faker->paragraph()
        ];
    }
}
