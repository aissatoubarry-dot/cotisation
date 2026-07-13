<?php

$page = "paiement";

include __DIR__ . "/../layouts/header.php";

?>

<main class="flex-1 p-5">

    <h2 class="text-3xl font-bold">

        Historique des paiements

    </h2>

    <p class="text-gray-500 mt-1">

        Consultez vos cotisations enregistrées.

    </p>

    <!-- Recherche -->

    <div class="mt-6">

        <input
            type="text"
            placeholder="Rechercher..."
            class="w-full border rounded-xl p-3 outline-none focus:border-red-500">

    </div>

    <!-- Liste des paiements -->

    <div class="space-y-4 mt-6">

        <!-- Paiement -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Cotisation Hebdomadaire

                </h3>

                <span class="text-green-600 font-semibold">

                    Payée

                </span>

            </div>

            <p class="text-gray-500 mt-2">

                Date : 12/07/2026

            </p>

            <p class="text-gray-500">

                Montant : 2 000 FCFA

            </p>

        </div>

        <!-- Paiement -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Cotisation Anniversaire

                </h3>

                <span class="text-green-600 font-semibold">

                    Payée

                </span>

            </div>

            <p class="text-gray-500 mt-2">

                Date : 20/07/2026

            </p>

            <p class="text-gray-500">

                Montant : 5 000 FCFA

            </p>

        </div>

        <!-- Paiement -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Cotisation Décès

                </h3>

                <span class="text-red-600 font-semibold">

                    En attente

                </span>

            </div>

            <p class="text-gray-500 mt-2">

                Date : --

            </p>

            <p class="text-gray-500">

                Montant : 3 000 FCFA

            </p>

        </div>

        <!-- Paiement -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Cotisation Hebdomadaire

                </h3>

                <span class="text-green-600 font-semibold">

                    Payée

                </span>

            </div>

            <p class="text-gray-500 mt-2">

                Date : 26/07/2026

            </p>

            <p class="text-gray-500">

                Montant : 2 000 FCFA

            </p>

        </div>

    </div>

</main>

<?php



include __DIR__ . "/../layouts/footer.php";
?>