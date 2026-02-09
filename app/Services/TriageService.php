<?php

namespace App\Services;

class TriageService
{

    private static function normalizeMedications(array $rawMedications): array
    {
        $map = [
            'Paracetamol' => 'Medicamentos',
            'Ibuprofeno' => 'Medicamentos',
            'Aspirina' => 'Medicamentos',
            'Amoxicilina' => 'Medicamentos',
            'Azitromicina' => 'Medicamentos',

            'Antibióticos' => 'Grupos terapéuticos',
            'Analgésicos' => 'Grupos terapéuticos',
            'Antihistamínicos' => 'Grupos terapéuticos',

            'Reposo' => 'Indicaciones',
            'Hidratación' => 'Indicaciones',
            'Aislamiento' => 'Indicaciones',
            'Emergencias' => 'Indicaciones',
            'Seguimiento médico' => 'Indicaciones',
            'Urgencias' => 'Indicaciones',
        ];

        $grouped = [];

        foreach ($rawMedications as $med) {
            $section = $map[$med] ?? 'Otros';
            $grouped[$section][] = $med;
        }

        return $grouped;
    }
    public static function evaluate(array $symptoms): array
    {

        if (count($symptoms) <= 2) {
            return [
                'diagnosis' => [
                    'Información insuficiente para realizar un diagnóstico confiable'
                ],
                'medications' => [],
                'triage_level' => 0,
            ];
        }

        $diseases = [

            'COVID-19' => [
                'symptoms' => [
                    'fiebre' => 3,
                    'tos' => 2,
                    'dificultad_respirar' => 4,
                    'perdida_olfato' => 3,
                    'fatiga' => 2,
                ],
                'triage_level' => 1,
                'medications' => ['Paracetamol', 'Reposo', 'Aislamiento'],
            ],

            'Gripe' => [
                'symptoms' => [
                    'fiebre' => 3,
                    'tos' => 2,
                    'dolor_garganta' => 2,
                    'fatiga' => 2,
                    'dolor_muscular' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Paracetamol', 'Reposo'],
            ],

            'Neumonía' => [
                'symptoms' => [
                    'fiebre' => 3,
                    'tos' => 3,
                    'dolor_pecho' => 4,
                    'dificultad_respirar' => 4,
                ],
                'triage_level' => 1,
                'medications' => ['Antibióticos', 'Oxígeno'],
            ],

            'Bronquitis' => [
                'symptoms' => [
                    'tos' => 3,
                    'tos_con_flema' => 4,
                    'fatiga' => 2,
                    'dolor_pecho' => 2,
                ],
                'triage_level' => 2,
                'medications' => ['Expectorantes', 'Reposo'],
            ],

            'Asma' => [
                'symptoms' => [
                    'dificultad_respirar' => 4,
                    'tos' => 2,
                    'dolor_pecho' => 2,
                    'ansiedad' => 2,
                ],
                'triage_level' => 2,
                'medications' => ['Inhalador', 'Broncodilatador'],
            ],

            'Gastritis' => [
                'symptoms' => [
                    'dolor_abdominal' => 3,
                    'nauseas' => 2,
                    'vomitos' => 2,
                    'ardor_estomacal' => 3,
                ],
                'triage_level' => 3,
                'medications' => ['Antiácidos', 'Dieta blanda'],
            ],

            'Gastroenteritis' => [
                'symptoms' => [
                    'diarrea' => 4,
                    'vomitos' => 3,
                    'dolor_abdominal' => 3,
                    'fiebre' => 2,
                ],
                'triage_level' => 2,
                'medications' => ['Suero oral', 'Reposo'],
            ],

            'Migraña' => [
                'symptoms' => [
                    'dolor_cabeza' => 4,
                    'nauseas' => 2,
                    'vision_borrosa' => 2,
                    'mareos' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Analgésicos'],
            ],

            'Hipertensión' => [
                'symptoms' => [
                    'dolor_cabeza' => 2,
                    'mareos' => 3,
                    'palpitaciones' => 2,
                    'vision_borrosa' => 2,
                ],
                'triage_level' => 2,
                'medications' => ['Antihipertensivos'],
            ],

            'Infarto' => [
                'symptoms' => [
                    'dolor_pecho' => 4,
                    'dificultad_respirar' => 4,
                    'sudoracion' => 3,
                    'desmayo' => 4,
                ],
                'triage_level' => 1,
                'medications' => ['Aspirina', 'Urgencias'],
            ],

            'Ansiedad' => [
                'symptoms' => [
                    'palpitaciones' => 3,
                    'mareos' => 2,
                    'sudoracion' => 2,
                    'ansiedad' => 3,
                ],
                'triage_level' => 3,
                'medications' => ['Respiración guiada', 'Reposo'],
            ],

            'Depresión' => [
                'symptoms' => [
                    'fatiga' => 2,
                    'perdida_apetito' => 2,
                    'insomnio' => 3,
                    'tristeza' => 3,
                ],
                'triage_level' => 2,
                'medications' => ['Apoyo psicológico'],
            ],

            'Anemia' => [
                'symptoms' => [
                    'fatiga' => 3,
                    'mareos' => 3,
                    'palidez' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Hierro'],
            ],

            'Alergia' => [
                'symptoms' => [
                    'estornudos' => 3,
                    'congestion_nasal' => 3,
                    'erupcion_piel' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Antihistamínicos'],
            ],

            'Sinusitis' => [
                'symptoms' => [
                    'dolor_cabeza' => 3,
                    'congestion_nasal' => 3,
                    'dolor_facial' => 3,
                ],
                'triage_level' => 3,
                'medications' => ['Descongestionantes'],
            ],

            'Otitis' => [
                'symptoms' => [
                    'dolor_oido' => 4,
                    'fiebre' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Analgésicos'],
            ],

            'Faringitis' => [
                'symptoms' => [
                    'dolor_garganta' => 4,
                    'fiebre' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Analgésicos'],
            ],

            'Artritis' => [
                'symptoms' => [
                    'dolor_articular' => 4,
                    'hinchazon' => 3,
                ],
                'triage_level' => 3,
                'medications' => ['Antiinflamatorios'],
            ],

            'Lumbalgia' => [
                'symptoms' => [
                    'dolor_espalda' => 4,
                    'rigidez' => 3,
                ],
                'triage_level' => 3,
                'medications' => ['Analgésicos'],
            ],

            'Infección urinaria' => [
                'symptoms' => [
                    'ardor_orinar' => 4,
                    'dolor_abdominal' => 2,
                    'fiebre' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Antibióticos'],
            ],

            'Diabetes' => [
                'symptoms' => [
                    'sed_excesiva' => 3,
                    'fatiga' => 2,
                    'vision_borrosa' => 2,
                ],
                'triage_level' => 2,
                'medications' => ['Control glucosa'],
            ],

            'Hipoglucemia' => [
                'symptoms' => [
                    'mareos' => 3,
                    'sudoracion' => 3,
                    'confusion' => 3,
                ],
                'triage_level' => 2,
                'medications' => ['Glucosa'],
            ],

            'Epilepsia' => [
                'symptoms' => [
                    'convulsiones' => 4,
                    'desmayo' => 3,
                ],
                'triage_level' => 1,
                'medications' => ['Anticonvulsivos'],
            ],

            'Dengue' => [
                'symptoms' => [
                    'fiebre' => 4,
                    'dolor_muscular' => 3,
                    'dolor_cabeza' => 3,
                ],
                'triage_level' => 2,
                'medications' => ['Paracetamol', 'Hidratación'],
            ],

            'Zika' => [
                'symptoms' => [
                    'fiebre' => 2,
                    'erupcion_piel' => 3,
                    'dolor_articular' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Reposo'],
            ],

            'Chikungunya' => [
                'symptoms' => [
                    'fiebre' => 3,
                    'dolor_articular' => 4,
                ],
                'triage_level' => 2,
                'medications' => ['Analgésicos'],
            ],

            'COVID prolongado' => [
                'symptoms' => [
                    'fatiga' => 3,
                    'dificultad_respirar' => 2,
                    'confusion' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Seguimiento médico'],
            ],

            'Colon irritable' => [
                'symptoms' => [
                    'dolor_abdominal' => 3,
                    'estreñimiento' => 3,
                    'diarrea' => 3,
                    'ansiedad' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Dieta', 'Antiespasmódicos'],
            ],

            'Infección cutánea' => [
                'symptoms' => [
                    'erupcion_piel' => 4,
                    'hinchazon' => 3,
                    'fiebre' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Antibióticos tópicos'],
            ],

            'Insuficiencia renal' => [
                'symptoms' => [
                    'hinchazon' => 3,
                    'fatiga' => 3,
                    'confusion' => 2,
                ],
                'triage_level' => 2,
                'medications' => ['Evaluación médica'],
            ],

            'Deshidratación' => [
                'symptoms' => [
                    'sed_excesiva' => 4,
                    'mareos' => 3,
                    'fatiga' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Hidratación oral'],
            ],

            'Infección urinaria alta' => [
                'symptoms' => [
                    'ardor_orinar' => 4,
                    'fiebre' => 3,
                    'dolor_espalda' => 3,
                ],
                'triage_level' => 2,
                'medications' => ['Antibióticos'],
            ],

            'Accidente cerebrovascular' => [
                'symptoms' => [
                    'confusion' => 4,
                    'desmayo' => 4,
                    'vision_borrosa' => 3,
                ],
                'triage_level' => 1,
                'medications' => ['Emergencias'],
            ],

            'Trastorno musculoesquelético' => [
                'symptoms' => [
                    'dolor_espalda' => 3,
                    'rigidez' => 3,
                    'dolor_articular' => 3,
                ],
                'triage_level' => 3,
                'medications' => ['Analgésicos', 'Reposo'],
            ],

            'Dermatitis alérgica' => [
                'symptoms' => [
                    'erupcion_piel' => 4,
                    'picazon' => 3,
                ],
                'triage_level' => 3,
                'medications' => ['Antihistamínicos'],
            ],

            'Sepsis (sospecha)' => [
                'symptoms' => [
                    'fiebre' => 4,
                    'confusion' => 3,
                    'sudoracion' => 3,
                    'desmayo' => 3,
                ],
                'triage_level' => 1,
                'medications' => ['Emergencias'],
            ],

            'Fatiga crónica' => [
                'symptoms' => [
                    'fatiga' => 4,
                    'dolor_muscular' => 2,
                    'confusion' => 2,
                ],
                'triage_level' => 3,
                'medications' => ['Seguimiento médico'],
            ],
        ];

        $results = [];

        usort($results, fn($a, $b) => $b['probability'] <=> $a['probability']);

        foreach ($diseases as $disease => $data) {
            $score = 0;
            $maxScore = array_sum($data['symptoms']);

            foreach ($symptoms as $symptom) {
                if (isset($data['symptoms'][$symptom])) {
                    $score += $data['symptoms'][$symptom];
                }
            }

            if ($score > 0) {
                $results[] = [
                    'disease' => $disease,
                    'probability' => round(($score / $maxScore) * 100),
                    'triage_level' => $data['triage_level'],
                    'medications' => $data['medications'],
                ];
            }
        }

        usort($results, fn($a, $b) => $b['probability'] <=> $a['probability']);

        if (count($results) > 6) {
            $results = array_values(
                array_filter($results, fn($r) => $r['probability'] >= 40)
            );
        }

        $topResults = array_slice($results, 0, 3);

        $maxProbability = $topResults[0]['probability'] ?? 0;

        $topProbDiseases = array_filter(
            $topResults,
            fn($r) => $r['probability'] === $maxProbability
        );

        $triageLevel = min(array_column($topProbDiseases, 'triage_level'));

        $hasHigherRisk = false;

        foreach ($topResults as $r) {
            if ($r['triage_level'] < $triageLevel) {
                $hasHigherRisk = true;
                break;
            }
        }

        $triageLabel = match ($triageLevel) {
            1 => 'Urgente',
            2 => 'Prioritaria',
            3 => 'Estable',
            default => 'Indefinido',
        };

        if ($hasHigherRisk) {
            $triageLabel .= ' (con posible riesgo mayor)';
        }

        $rawMedications = array_values(
            array_unique(
                array_merge(...array_column($topResults, 'medications'))
            )
        );

        $groupedMedications = self::normalizeMedications($rawMedications);

        return [
            'diagnosis' => array_map(
                fn($r) => $r['disease'] . ' (' . $r['probability'] . '%)',
                $results
            ),

            'medications' => $groupedMedications,

            'triage_level' => $triageLevel,

            'triage_label' => $triageLabel,
        ];
    }
}