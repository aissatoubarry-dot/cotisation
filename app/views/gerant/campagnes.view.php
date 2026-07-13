<?php

$page = "campagne";

include __DIR__ . "/../layouts/header.php";


?>

<main class="flex-1 p-5">

    <h2 class="text-3xl font-bold">

        Campagnes

    </h2>

    <p class="text-gray-500 mt-1">

        Liste des campagnes de cotisation.

    </p>


    <div class="mt-6">

        <input
            type="text"
            placeholder="Rechercher une campagne..."
            class="w-full border rounded-xl p-3 outline-none focus:border-red-500">

    </div>


    <div class="space-y-5 mt-6">


        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between items-center">

                <h3 class="font-bold text-lg">

                    Cotisation Hebdomadaire

                </h3>

                <span
                    class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                    Ouverte

                </span>

            </div>

            <p class="text-gray-500 mt-3">

                Début : 01/07/2026

            </p>

            <p class="text-gray-500">

                Fin : 07/07/2026

            </p>

            <p class="text-gray-500">

                Montant : 2 000 FCFA

            </p>

        </div>

        <!-- Campagne -->

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between items-center">

                <h3 class="font-bold text-lg">

                    Cotisation Anniversaire

                </h3>

                <span
                    class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                    En cours

                </span>

            </div>

            <p class="text-gray-500 mt-3">

                Début : 22/07/2026

            </p>

            <p class="text-gray-500">

                Fin : 31/07/2026

            </p>

            <p class="text-gray-500">

                Montant : 5 000 FCFA

            </p>

        </div>


        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between items-center">

                <h3 class="font-bold text-lg">

                    Cotisation Décès

                </h3>

                <span
                    class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                    Clôturée

                </span>

            </div>

            <p class="text-gray-500 mt-3">

                Début : 10/06/2026

            </p>

            <p class="text-gray-500">

                Fin : 17/06/2026

            </p>

            <p class="text-gray-500">

                Montant : Libre

            </p>

        </div>

    </div>

</main>

<?php

include __DIR__ . "/../layouts/footer.php";

?>