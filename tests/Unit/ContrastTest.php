<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Vérifie que la palette « Terre et bouteille » respecte WCAG 2.1 AA.
 *
 * Les valeurs ne sont pas recopiées dans le test : elles sont lues directement
 * dans resources/css/tokens.css, qui reste la source unique. Modifier une teinte
 * sans vérifier son contraste casse donc la suite de tests.
 */
class ContrastTest extends TestCase
{
    private const AA_TEXT = 4.5;

    private const AA_UI = 3.0;

    /** @var array<string, array<string, string>> */
    private array $themes = [];

    protected function setUp(): void
    {
        parent::setUp();

        $css = file_get_contents(__DIR__.'/../../resources/css/tokens.css');

        $this->themes = [
            'clair' => $this->tokens($css, '/:root\s*\{(.*?)\}/s'),
            'sombre' => $this->tokens($css, '/\[data-theme=[\'"]dark[\'"]\]\s*\{(.*?)\}/s'),
        ];

        $this->assertNotEmpty($this->themes['clair'], 'Le bloc :root est introuvable dans tokens.css.');
        $this->assertNotEmpty($this->themes['sombre'], 'Le bloc [data-theme="dark"] est introuvable dans tokens.css.');
    }

    /** @return array<string, string> */
    private function tokens(string $css, string $pattern): array
    {
        if (preg_match($pattern, $css, $matches) !== 1) {
            return [];
        }

        preg_match_all('/--([a-z0-9-]+)\s*:\s*(#[0-9a-fA-F]{6})\s*;/', $matches[1], $found, PREG_SET_ORDER);

        $tokens = [];
        foreach ($found as $match) {
            $tokens[$match[1]] = strtolower($match[2]);
        }

        return $tokens;
    }

    /**
     * Paires texte et interface à vérifier : [libellé, premier token, second token, seuil].
     *
     * @return array<int, array{0: string, 1: string, 2: string, 3: float}>
     */
    private function pairs(): array
    {
        return [
            ['ink / canvas', 'ink', 'canvas', self::AA_TEXT],
            ['ink / surface', 'ink', 'surface', self::AA_TEXT],
            ['ink-2 / canvas', 'ink-2', 'canvas', self::AA_TEXT],
            ['ink-2 / surface', 'ink-2', 'surface', self::AA_TEXT],
            ['ink-3 / canvas', 'ink-3', 'canvas', self::AA_TEXT],
            ['ink-3 / surface', 'ink-3', 'surface', self::AA_TEXT],
            ['on-primary / primary', 'on-primary', 'primary', self::AA_TEXT],
            ['on-action / action', 'on-action', 'action', self::AA_TEXT],
            ['on-action / action-hover', 'on-action', 'action-hover', self::AA_TEXT],
            ['on-gold / gold', 'on-gold', 'gold', self::AA_TEXT],
            ['success / success-bg', 'success', 'success-bg', self::AA_TEXT],
            ['warning / warning-bg', 'warning', 'warning-bg', self::AA_TEXT],
            ['danger / danger-bg', 'danger', 'danger-bg', self::AA_TEXT],
            ['link / surface', 'link', 'surface', self::AA_TEXT],
            ['link / canvas', 'link', 'canvas', self::AA_TEXT],
            ['line / surface (interface)', 'line', 'surface', self::AA_UI],
            ['line / canvas (interface)', 'line', 'canvas', self::AA_UI],
            ['focus / canvas (interface)', 'focus', 'canvas', self::AA_UI],
            ['focus / surface (interface)', 'focus', 'surface', self::AA_UI],
        ];
    }

    public function test_palette_respecte_aa_en_theme_clair(): void
    {
        $this->assertThemeRespectsAa('clair');
    }

    public function test_palette_respecte_aa_en_theme_sombre(): void
    {
        $this->assertThemeRespectsAa('sombre');
    }

    public function test_l_or_mousse_n_est_jamais_utilise_en_texte_sur_fond_clair(): void
    {
        // Interdiction métier : #F59E0B en texte sur sable ≈ 2:1.
        $ratio = $this->ratio($this->themes['clair']['gold'], $this->themes['clair']['canvas']);

        $this->assertLessThan(
            self::AA_UI,
            $ratio,
            'Si cette assertion casse, la règle « or mousse en fond uniquement » doit être revue dans la documentation.'
        );
    }

    public function test_chaque_couleur_tailwind_existe_dans_les_jetons(): void
    {
        $app = file_get_contents(__DIR__.'/../../resources/css/app.css');
        preg_match('/@theme inline\s*\{(.*?)\n\}/s', $app, $themeBlock);

        $this->assertNotEmpty($themeBlock, 'Le bloc @theme inline est introuvable dans app.css.');

        preg_match_all('/--color-([a-z0-9-]+)\s*:\s*var\(--([a-z0-9-]+)\)/', $themeBlock[1], $found, PREG_SET_ORDER);

        $this->assertNotEmpty($found, 'Aucun mapping de couleur trouvé dans @theme inline.');

        foreach ($found as [$full, $utility, $token]) {
            $this->assertArrayHasKey(
                $token,
                $this->themes['clair'],
                "La classe Tailwind `{$utility}` pointe vers le jeton --{$token} qui n'existe pas dans tokens.css."
            );
        }
    }

    private function assertThemeRespectsAa(string $theme): void
    {
        $tokens = $this->themes[$theme];

        foreach ($this->pairs() as [$label, $foreground, $background, $threshold]) {
            foreach ([$foreground, $background] as $token) {
                $this->assertArrayHasKey($token, $tokens, "Jeton --{$token} manquant dans le thème {$theme}.");
            }

            $ratio = $this->ratio($tokens[$foreground], $tokens[$background]);

            $this->assertGreaterThanOrEqual(
                $threshold,
                $ratio,
                sprintf(
                    '[%s] %s = %.2f:1, sous le seuil de %.1f:1. Ajuste la teinte d\'un cran plutôt que d\'abaisser le seuil.',
                    $theme,
                    $label,
                    $ratio,
                    $threshold
                )
            );
        }
    }

    private function ratio(string $foreground, string $background): float
    {
        $lighter = max($this->luminance($foreground), $this->luminance($background));
        $darker = min($this->luminance($foreground), $this->luminance($background));

        return ($lighter + 0.05) / ($darker + 0.05);
    }

    private function luminance(string $hex): float
    {
        $hex = ltrim($hex, '#');
        $channels = [];

        foreach ([0, 2, 4] as $offset) {
            $value = hexdec(substr($hex, $offset, 2)) / 255;
            $channels[] = $value <= 0.03928
                ? $value / 12.92
                : (($value + 0.055) / 1.055) ** 2.4;
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }
}
