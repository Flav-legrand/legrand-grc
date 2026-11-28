<?php
declare(strict_types=1);

/**
 * Méthode de cotation (voir docs/02-methode-analyse-risques.md)
 * Niveau de risque = Vraisemblance (1-4) × Gravité (1-4) → 1 à 16
 */
function risk_score(?int $likelihood, ?int $impact): ?int
{
    return ($likelihood && $impact) ? $likelihood * $impact : null;
}

function risk_level(?int $score): string
{
    return match (true) {
        $score === null => 'na',
        $score >= 12    => 'critique',
        $score >= 8     => 'eleve',
        $score >= 4     => 'moyen',
        default         => 'faible',
    };
}

function risk_level_label(string $level): string
{
    return ['critique' => 'Critique', 'eleve' => 'Élevé', 'moyen' => 'Moyen', 'faible' => 'Faible', 'na' => '—'][$level];
}

function risk_badge(?int $score): string
{
    $lvl = risk_level($score);
    return '<span class="badge lvl-' . $lvl . '">' . ($score ?? '—') . ' · ' . risk_level_label($lvl) . '</span>';
}

/** Matrice 4×4 : nombre de risques par case (brut ou résiduel). */
function risk_matrix(bool $residual = false): array
{
    $sql = $residual
        ? "SELECT residual_likelihood AS l, residual_impact AS i FROM risks WHERE status <> 'clos' AND residual_likelihood IS NOT NULL AND residual_impact IS NOT NULL"
        : "SELECT likelihood AS l, impact AS i FROM risks WHERE status <> 'clos' AND likelihood IS NOT NULL AND impact IS NOT NULL";
    $m = array_fill(1, 4, array_fill(1, 4, 0));
    foreach (all($sql) as $r) {
        $m[(int) $r['l']][(int) $r['i']]++;
    }
    return $m;
}

function asset_criticality(array $a): int
{
    return max((int) $a['confidentiality'], (int) $a['integrity'], (int) $a['availability']);
}
