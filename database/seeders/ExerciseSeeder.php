<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exercise;

class ExerciseSeeder extends Seeder
{
    /**
     * Cadastra todos os exercícios oficiais do SALES FIT com os valores padrão.
     * O campo de imagem fica preparado no padrão images/exercises/nome-do-exercicio.webp.
     */

    /**
     * Mapa explícito nome → slug do arquivo de imagem.
     * Mantido manual para garantir exatamente o padrão definido:
     * minúsculas, sem acentos, com hífen e sem preposições.
     */
    private const IMAGE_SLUGS = [
        'Afundo' => 'afundo',
        'Leg Press' => 'leg-press',
        'Cadeira Extensora' => 'cadeira-extensora',
        'Agachamento Búlgaro' => 'agachamento-bulgaro',
        'Panturrilha' => 'panturrilha',
        'Peitoral Voadora' => 'peitoral-voadora',
        'Supino Inclinado' => 'supino-inclinado',
        'Crucifixo/Crossover' => 'crucifixo-crossover',
        'Desenvolvimento de Ombro' => 'desenvolvimento-ombro',
        'Elevação Lateral' => 'elevacao-lateral',
        'Tríceps na Polia' => 'triceps-polia',
        'Tríceps Francês' => 'triceps-frances',
        'Mesa Flexora' => 'mesa-flexora',
        'Stiff' => 'stiff',
        'Cadeira Flexora' => 'cadeira-flexora',
        'Flexora Unilateral' => 'flexora-unilateral',
        'Puxada Frontal' => 'puxada-frontal',
        'Remada Curvada' => 'remada-curvada',
        'Remada Baixa' => 'remada-baixa',
        'Remada Cavalinho' => 'remada-cavalinho',
        'Rosca Direta' => 'rosca-direta',
        'Rosca Martelo' => 'rosca-martelo',
        'Rosca Scott' => 'rosca-scott',
        'Hip Thrust' => 'hip-thrust',
        'Glúteo na Polia' => 'gluteo-polia',
        'Cadeira Abdutora' => 'cadeira-abdutora',
        'Cadeira Adutora' => 'cadeira-adutora',
    ];
    public function run(): void
    {
        $exercises = [
            // QUADRÍCEPS
            [
                'name' => 'Afundo',
                'muscle_group' => 'Quadríceps',
                'description' => 'Passo à frente com o tronco ereto, desça até o joelho de trás quase tocar o chão.',
                'sets' => 3,
                'reps' => '12',
                'rest_seconds' => 60,
            ],
            [
                'name' => 'Leg Press',
                'muscle_group' => 'Quadríceps',
                'description' => 'Ajuste o banco, apoie os pés na plataforma e empurre sem travar os joelhos.',
                'sets' => 4,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Cadeira Extensora',
                'muscle_group' => 'Quadríceps',
                'description' => 'Sentado, estenda as pernas até quase travar e desça controlado.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 45,
            ],
            [
                'name' => 'Agachamento Búlgaro',
                'muscle_group' => 'Quadríceps',
                'description' => 'Um pé apoiado atrás, desça com o tronco ereto mantendo o joelho alinhado.',
                'sets' => 3,
                'reps' => '10',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Panturrilha',
                'muscle_group' => 'Panturrilha',
                'description' => 'Em pé ou sentado, suba na ponta dos pés com amplitude completa.',
                'sets' => 4,
                'reps' => '15-20',
                'rest_seconds' => 30,
            ],
            [
                'name' => 'Cadeira Adutora',
                'muscle_group' => 'Quadríceps',
                'description' => 'Sentado, una as pernas contra a resistência do aparelho com controle, sem travar os joelhos.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 45,
            ],

            // PEITO + TRÍCEPS + OMBRO
            [
                'name' => 'Peitoral Voadora',
                'muscle_group' => 'Peito',
                'description' => 'Sentado, una os braços à frente do peito contra a resistência e retorne controlado.',
                'sets' => 4,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Supino Inclinado',
                'muscle_group' => 'Peito',
                'description' => 'Banco inclinado, desça a barra até o peito superior e empurre para cima.',
                'sets' => 3,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Crucifixo/Crossover',
                'muscle_group' => 'Peito',
                'description' => 'Abra os braços lateralmente e feche à frente do peito com leve flexão.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 45,
            ],
            [
                'name' => 'Desenvolvimento de Ombro',
                'muscle_group' => 'Ombro',
                'description' => 'Empurre a carga acima da cabeça mantendo o core estável.',
                'sets' => 3,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Elevação Lateral',
                'muscle_group' => 'Ombro',
                'description' => 'Eleve os braços lateralmente até a linha dos ombros, desça controlado.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 45,
            ],
            [
                'name' => 'Tríceps na Polia',
                'muscle_group' => 'Tríceps',
                'description' => 'Com os cotovelos fixos, estenda os braços empurrando a barra para baixo.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 45,
            ],
            [
                'name' => 'Tríceps Francês',
                'muscle_group' => 'Tríceps',
                'description' => 'Cotovelos apontando para cima, flexione e estenda o antebraço atrás da cabeça.',
                'sets' => 3,
                'reps' => '10-12',
                'rest_seconds' => 60,
            ],

            // POSTERIOR DE COXA
            [
                'name' => 'Mesa Flexora',
                'muscle_group' => 'Posterior de Coxa',
                'description' => 'Deitado, flexione os joelhos trazendo o rolo em direção ao glúteo.',
                'sets' => 4,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Stiff',
                'muscle_group' => 'Posterior de Coxa',
                'description' => 'Com as pernas semiflexionadas, desça o tronco com a barra junto às coxas.',
                'sets' => 4,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Cadeira Flexora',
                'muscle_group' => 'Posterior de Coxa',
                'description' => 'Sentado, flexione os joelhos contra a resistência do aparelho.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 45,
            ],
            [
                'name' => 'Flexora Unilateral',
                'muscle_group' => 'Posterior de Coxa',
                'description' => 'Em pé, flexione uma perna por vez contra a resistência da polia.',
                'sets' => 3,
                'reps' => '12',
                'rest_seconds' => 45,
            ],

            // COSTAS + BÍCEPS
            [
                'name' => 'Puxada Frontal',
                'muscle_group' => 'Costas',
                'description' => 'Puxe a barra em direção ao peito superior, controlando a descida.',
                'sets' => 4,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Remada Curvada',
                'muscle_group' => 'Costas',
                'description' => 'Tronco inclinado, puxe a barra em direção ao abdômen sem balançar.',
                'sets' => 4,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Remada Baixa',
                'muscle_group' => 'Costas',
                'description' => 'Sentado, puxe a alavanca em direção ao abdômen mantendo a coluna neutra.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 60,
            ],
            [
                'name' => 'Remada Cavalinho',
                'muscle_group' => 'Costas',
                'description' => 'Com apoio de peito, puxe o peso em direção ao tronco com os cotovelos altos.',
                'sets' => 3,
                'reps' => '10-12',
                'rest_seconds' => 60,
            ],
            [
                'name' => 'Rosca Direta',
                'muscle_group' => 'Bíceps',
                'description' => 'Braços estendidos, flexione os cotovelos subindo a barra sem balançar.',
                'sets' => 3,
                'reps' => '10-12',
                'rest_seconds' => 60,
            ],
            [
                'name' => 'Rosca Martelo',
                'muscle_group' => 'Bíceps',
                'description' => 'Pegada neutra, flexione os cotovelos mantendo os punhos firmes.',
                'sets' => 3,
                'reps' => '12',
                'rest_seconds' => 45,
            ],
            [
                'name' => 'Rosca Scott',
                'muscle_group' => 'Bíceps',
                'description' => 'Braços apoiados no banco inclinado, flexione os cotovelos com controle.',
                'sets' => 3,
                'reps' => '10-12',
                'rest_seconds' => 60,
            ],

            // GLÚTEOS
            [
                'name' => 'Hip Thrust',
                'muscle_group' => 'Glúteos',
                'description' => 'Apoie o tronco no banco e eleve o quadril até alinhar ombros, quadril e joelhos.',
                'sets' => 4,
                'reps' => '10-12',
                'rest_seconds' => 90,
            ],
            [
                'name' => 'Glúteo na Polia',
                'muscle_group' => 'Glúteos',
                'description' => 'Com a tornozeleira, estenda a perna para trás contra a resistência da polia.',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 45,
            ],
            [
                'name' => 'Cadeira Abdutora',
                'muscle_group' => 'Glúteos',
                'description' => 'Sentado, abra as pernas contra a resistência do aparelho com controle.',
                'sets' => 3,
                'reps' => '15',
                'rest_seconds' => 45,
            ],
        ];

        foreach ($exercises as $data) {
            $slug = self::IMAGE_SLUGS[$data['name']];
            $image = 'images/exercises/' . $slug . '.webp';
            $imageStart = 'images/exercises/' . $slug . '_start.webp';
            $imagePeak = 'images/exercises/' . $slug . '_peak.webp';

            Exercise::updateOrCreate(
                ['name' => $data['name']],
                [
                    'muscle_group' => $data['muscle_group'],
                    'description' => $data['description'],
                    'sets' => $data['sets'],
                    'reps' => $data['reps'],
                    'rest_seconds' => $data['rest_seconds'],
                    'image' => $image,
                    'image_start' => $imageStart,
                    'image_peak' => $imagePeak,
                ]
            );
        }
    }
}