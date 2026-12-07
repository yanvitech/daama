<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('owner.dashboard', [
            'today' => $this->todayFigures(),
            'crates' => $this->crateFigures(),
            'receivables' => $this->receivableFigures(),
            'deliveries' => $this->deliveryRows(),
            'alerts' => $this->alertRows(),
        ]);
    }

    /*
     * Les données ci-dessous sont des valeurs de démonstration : elles servent à
     * juger la mise en page tant que les tables métier n'existent pas. Elles sont
     * remplacées par les requêtes réelles à l'étape « domaines » et ne doivent
     * jamais être présentées comme des chiffres du dépôt.
     *
     * @return array<string, mixed>
     */
    private function todayFigures(): array
    {
        return [
            'expected' => 219500,
            'collected' => 184500,
            'deliveries' => 23,
            'shops' => 12,
            'outstanding' => 34000,
            'collected_ratio' => 84,
        ];
    }

    /** @return array<string, mixed> */
    private function crateFigures(): array
    {
        return [
            'out' => 148,
            'at_depot' => 92,
            'with_driver' => 2,
            'broken_this_month' => 3,
            'oldest_days' => 21,
            'oldest_shop' => 'Buvette Le Palmier',
        ];
    }

    /** @return array<string, mixed> */
    private function receivableFigures(): array
    {
        return [
            'total' => 412000,
            'overdue' => 3,
            'settled_ratio' => 71,
            'rows' => [
                ['shop' => 'Chez Sika', 'amount' => 34500, 'days' => 27, 'status' => 'danger', 'label' => 'Impayé'],
                ['shop' => 'Buvette Le Palmier', 'amount' => 96000, 'days' => 14, 'status' => 'warning', 'label' => 'En retard'],
                ['shop' => 'Dépôt Relais Zongo', 'amount' => 12000, 'days' => 6, 'status' => 'gold', 'label' => 'À relancer'],
            ],
        ];
    }

    /** @return list<array<string, mixed>> */
    private function deliveryRows(): array
    {
        return [
            ['ref' => 'T-248', 'shop' => 'Chez Adjovi', 'driver' => 'Rachidi', 'crates' => 12, 'amount' => 184500, 'time' => '08:42', 'tone' => 'success', 'icon' => 'check', 'label' => 'Payé'],
            ['ref' => 'T-247', 'shop' => 'Buvette Le Palmier', 'driver' => 'Rachidi', 'crates' => 24, 'amount' => 96000, 'time' => '09:15', 'tone' => 'warning', 'icon' => 'clock', 'label' => 'Crédit'],
            ['ref' => 'T-246', 'shop' => 'Chez Sika', 'driver' => 'Moussa', 'crates' => 6, 'amount' => 34500, 'time' => '10:03', 'tone' => 'danger', 'icon' => 'alert', 'label' => 'Partiel'],
            ['ref' => 'T-245', 'shop' => 'Bar La Paix', 'driver' => 'Moussa', 'crates' => 18, 'amount' => 142000, 'time' => '11:20', 'tone' => 'success', 'icon' => 'check', 'label' => 'Payé'],
            ['ref' => 'T-244', 'shop' => 'Dépôt Relais Zongo', 'driver' => 'Rachidi', 'crates' => 3, 'amount' => 12000, 'time' => '12:05', 'tone' => 'neutral', 'icon' => 'truck', 'label' => 'En route'],
        ];
    }

    /** @return list<array<string, mixed>> */
    private function alertRows(): array
    {
        return [
            ['tone' => 'danger', 'icon' => 'alert', 'title' => '3 casiers non rendus', 'detail' => 'Buvette Le Palmier, depuis 21 jours.'],
            ['tone' => 'warning', 'icon' => 'clock', 'title' => 'Stock bas sur 2 produits', 'detail' => 'Bock 65 cl : 4 casiers restants. Beaufort 33 cl : 2 casiers.'],
            ['tone' => 'warning', 'icon' => 'wallet', 'title' => 'Écart de caisse de 4 500 FCFA', 'detail' => 'Tournée de Moussa, hier soir.'],
        ];
    }
}
