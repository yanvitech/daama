<?php

namespace App\Support;

/**
 * Formateur unique des montants de Daama.
 *
 * Toute somme affichée passe par cette classe : entiers uniquement (pas de
 * décimales en FCFA), séparateur de milliers insécable pour que le montant ne
 * soit jamais coupé en fin de ligne.
 */
final class Money
{
    public const string CURRENCY = 'FCFA';

    /** Espace insécable (U+00A0). */
    private const string NBSP = "\u{00A0}";

    /**
     * Nombre seul, sans devise : « 184 500 ».
     */
    public static function amount(int $amount): string
    {
        return number_format($amount, 0, ',', self::NBSP);
    }

    /**
     * Montant complet en une chaîne : « 184 500 FCFA ».
     *
     * Utile pour WhatsApp, les PDF, les titres de page et les attributs.
     */
    public static function format(int $amount): string
    {
        return self::amount($amount).self::NBSP.self::CURRENCY;
    }
}
