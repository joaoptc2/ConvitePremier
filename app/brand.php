<?php
declare(strict_types=1);

/*
 * Identidade visual do evento: Clínica Plásticas+ e Dome Núcleo Avançado.
 * Para um próximo evento, troque os logos em assets/img e ajuste esta lista.
 */
function brand_logos(): array
{
    return [
        ['src' => 'assets/img/logo-plasticas.png', 'alt' => 'Clínica Plásticas+', 'w' => 520, 'h' => 184, 'class' => 'logo-plasticas'],
        ['src' => 'assets/img/logo-dome.png', 'alt' => 'Dome Núcleo Avançado', 'w' => 520, 'h' => 155, 'class' => 'logo-dome'],
    ];
}

function brand_name(): string
{
    return implode(' & ', array_column(brand_logos(), 'alt'));
}

/** Os dois logos lado a lado, separados por um fio. */
function brand_lockup(string $class = 'lockup'): string
{
    $parts = [];
    foreach (brand_logos() as $logo) {
        $parts[] = sprintf(
            '<img class="%s" src="%s" alt="%s" width="%d" height="%d">',
            e($logo['class']), e(asset($logo['src'])), e($logo['alt']), $logo['w'], $logo['h']
        );
    }
    return '<div class="' . e($class) . '">' . implode('<span class="lockup-sep" aria-hidden="true"></span>', $parts) . '</div>';
}

/** Ornamento de linhas inspirado no símbolo do Dome (três "D" sobrepostos). */
function brand_motif(string $class = 'motif'): string
{
    return '<svg class="' . e($class) . '" viewBox="0 0 170 112" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="1.3">'
        . '<path d="M1 1H46a55 55 0 0 1 0 110H1Z"/>'
        . '<path d="M46 1h45a55 55 0 0 1 0 110H46" stroke-opacity=".75"/>'
        . '<path d="M91 1h22a55 55 0 0 1 0 110H91" stroke-opacity=".5"/>'
        . '<path d="M1 56h45M46 56h45" stroke-opacity=".35"/>'
        . '</g></svg>';
}

/** Fio com o "+" da Plásticas+ ao centro. */
function brand_divider(): string
{
    return '<div class="ornament" aria-hidden="true"><span class="plus"></span></div>';
}

/** Layouts disponíveis para o convite e a página de fotos. */
function themes(): array
{
    return [
        'moderno' => ['label' => 'Moderno', 'desc' => 'Claro e leve, com o magenta da Plásticas+ em destaque.', 'color' => '#f3f5f8'],
        'elegante' => ['label' => 'Elegante', 'desc' => 'Fundo escuro, cartão marfim, molduras finas e tipografia clássica.', 'color' => '#161415'],
        'editorial' => ['label' => 'Editorial', 'desc' => 'Cartão largo dividido em duas colunas, título grande à esquerda, como uma revista.', 'color' => '#f3f5f8'],
        'arco' => ['label' => 'Arco', 'desc' => 'Cartão em forma de cúpula, tons azul-acinzentados do Dome e logos empilhados.', 'color' => '#e3e9f1'],
        'vibrante' => ['label' => 'Vibrante', 'desc' => 'Fundo magenta da Plásticas+, faixa preta com título em letras fortes.', 'color' => '#f11f78'],
    ];
}

/**
 * Layout em uso. O administrador logado pode pré-visualizar outro com ?tema=nome
 * sem alterar o que os convidados veem.
 */
function current_theme(): string
{
    static $theme = null;
    if ($theme !== null) {
        return $theme;
    }
    $theme = (string)setting('theme');
    $preview = (string)($_GET['tema'] ?? '');
    if ($preview !== '' && isset(themes()[$preview]) && isset($_COOKIE['convite_sess'])) {
        session_boot();
        if (!empty($_SESSION['admin'])) {
            $theme = $preview;
        }
    }
    return isset(themes()[$theme]) ? $theme : 'moderno';
}
