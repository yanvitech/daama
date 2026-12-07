<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_montant_avec_separateur_insecable(): void
    {
        $this->assertSame("184\u{00A0}500", Money::amount(184500));
    }

    public function test_montant_complet_avec_devise(): void
    {
        $this->assertSame("184\u{00A0}500\u{00A0}FCFA", Money::format(184500));
    }

    public function test_montant_sans_milliers(): void
    {
        $this->assertSame('0', Money::amount(0));
        $this->assertSame("500\u{00A0}FCFA", Money::format(500));
    }

    public function test_montant_negatif_reste_lisible(): void
    {
        $this->assertSame("-12\u{00A0}500", Money::amount(-12500));
    }

    public function test_aucune_decimale_meme_sur_gros_montant(): void
    {
        $formatted = Money::amount(123456789);

        $this->assertStringNotContainsString(',', $formatted);
        $this->assertSame("123\u{00A0}456\u{00A0}789", $formatted);
    }
}
