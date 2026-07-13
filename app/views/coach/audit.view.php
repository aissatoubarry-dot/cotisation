<?php

$page = "audit";


include __DIR__ . "/../layouts/header.php";

?>

<main class="flex-1 p-5">

    <h2 class="text-3xl font-bold">

        Journal d'audit

    </h2>

    <p class="text-gray-500 mt-1">

        Consultez les dernières actions effectuées.

    </p>

    <!-- Recherche -->

    <div class="mt-6">

        <input
            type="text"
            placeholder="Rechercher une action..."
            class="w-full border rounded-xl p-3 outline-none focus:border-red-500">

    </div>

    <!-- Liste des actions -->

    <div class="space-y-4 mt-6">

        <!-- Action -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Création d'une campagne

                </h3>

                <span class="text-sm text-gray-500">

                    12/07/2026

                </span>

            </div>

            <p class="text-gray-600 mt-2">

                Utilisateur : Gérant

            </p>

            <p class="text-gray-600">

                Campagne Hebdomadaire créée.

            </p>

        </div>

        <!-- Action -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Paiement enregistré

                </h3>

                <span class="text-sm text-gray-500">

                    12/07/2026

                </span>

            </div>

            <p class="text-gray-600 mt-2">

                Utilisateur : Gérant

            </p>

            <p class="text-gray-600">

                Paiement de 2 000 FCFA enregistré.

            </p>

        </div>

        <!-- Action -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Nouvelle inscription

                </h3>

                <span class="text-sm text-gray-500">

                    11/07/2026

                </span>

            </div>

            <p class="text-gray-600 mt-2">

                Utilisateur : Gérant

            </p>

            <p class="text-gray-600">

                Ajout d'un nouvel apprenant.

            </p>

        </div>

        <!-- Action -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold">

                    Campagne clôturée

                </h3>

                <span class="text-sm text-gray-500">

                    08/07/2026

                </span>

            </div>

            <p class="text-gray-600 mt-2">

                Utilisateur : Gérant

            </p>

            <p class="text-gray-600">

                Clôture de la campagne Décès.

            </p>

        </div>

    </div>

</main>

<?php


include __DIR__ . "/../layouts/footer.php";
?>