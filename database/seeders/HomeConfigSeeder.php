<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeConfig;

class HomeConfigSeeder extends Seeder
{
    public function run(): void
    {
        HomeConfig::firstOrCreate([], [
            'banner_1' => 'imagem/banner-1.png',
            'banner_2' => 'imagem/banner-2.png',
            'banner_3' => 'imagem/banner-3.png',

            'sobre_imagem' => 'https://i.pinimg.com/736x/37/48/6a/37486ab744f29130663b13151991a4f3.jpg',
            'sobre_titulo' => 'QUEM SOU?',
            'sobre_texto' => 'Valéria Maciel Estética é um espaço dedicado ao cuidado, bem-estar e autoestima. Com profissionais especializados, oferecemos serviços personalizados para elevar sua beleza natural e proporcionar uma experiência acolhedora.',

            'categoria_1_imagem' => 'https://i.pinimg.com/1200x/bb/0d/ff/bb0dff7adbd80c5ae3322f070bc562ed.jpg',
            'categoria_1_nome' => 'CORPO',

            'categoria_2_imagem' => 'https://i.pinimg.com/736x/38/8a/13/388a13e51c88ec9c1b6213cea12f06c7.jpg',
            'categoria_2_nome' => 'FACE',

            'categoria_3_imagem' => 'https://i.pinimg.com/736x/08/b0/9b/08b09bbe40c77c0201dde40c0ed07662.jpg',
            'categoria_3_nome' => 'CABELO',

            'categoria_4_imagem' => 'https://i.pinimg.com/736x/e7/a1/52/e7a152e37bcbfd9f444e1e51790a1083.jpg',
            'categoria_4_nome' => 'UNHA',
        ]);
    }
}
