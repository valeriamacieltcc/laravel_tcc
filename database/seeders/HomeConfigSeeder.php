<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeConfig;

class HomeConfigSeeder extends Seeder
{
    public function run(): void
    {
        HomeConfig::firstOrCreate([], [
            'banner_1' => 'https://i.pinimg.com/736x/11/01/35/110135440204d3a1bbb5b1a290157ca1.jpg',
            'banner_2' => 'https://i.pinimg.com/736x/52/c8/d5/52c8d51d35fadb2b18046e3e2f5297a1.jpg',
            'banner_3' => 'https://i.pinimg.com/736x/f1/ff/e9/f1ffe975372672f1ab3b65f433709a71.jpg',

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
