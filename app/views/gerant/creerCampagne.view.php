<?php

$page = "campagne";


include __DIR__ . "/../layouts/header.php";

?>

<main class="flex-1 p-5">

    <h2 class="text-3xl font-bold">

        Créer une campagne

    </h2>

    <p class="text-gray-500 mt-1">

        Renseignez les informations de la campagne.

    </p>

    <div class="bg-white rounded-2xl shadow-lg p-6 mt-6">

        <form class="space-y-5">

            <!-- Type -->

            <div>

                <label class="font-semibold">

                    Type de campagne

                </label>

                <select
                    class="w-full border rounded-xl p-3 mt-2 focus:border-red-500 outline-none">

                    <option>Hebdomadaire</option>
                    <option>Anniversaire</option>
                    <option>Décès</option>

                </select>

            </div>

            <!-- Nom -->

            <div>

                <label class="font-semibold">

                    Nom de la campagne

                </label>

                <input
                    type="text"
                    placeholder="Ex : Cotisation semaine 5"
                    class="w-full border rounded-xl p-3 mt-2 focus:border-red-500 outline-none">

            </div>

            <!-- Montant -->

            <div>

                <label class="font-semibold">

                    Montant (FCFA)

                </label>

                <input
                    type="number"
                    placeholder="Entrer le montant"
                    class="w-full border rounded-xl p-3 mt-2 focus:border-red-500 outline-none">

            </div>

            <!-- Date début -->

            <div>

                <label class="font-semibold">

                    Date de début

                </label>

                <input
                    type="date"
                    class="w-full border rounded-xl p-3 mt-2 focus:border-red-500 outline-none">

            </div>

            <!-- Date fin -->

            <div>

                <label class="font-semibold">

                    Date de fin

                </label>

                <input
                    type="date"
                    class="w-full border rounded-xl p-3 mt-2 focus:border-red-500 outline-none">

            </div>

            <!-- Description -->

            <div>

                <label class="font-semibold">

                    Description

                </label>

                <textarea
                    rows="3"
                    placeholder="Ajouter une description..."
                    class="w-full border rounded-xl p-3 mt-2 focus:border-red-500 outline-none"></textarea>

            </div>

            <button
                class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-xl">

                Créer la campagne

            </button>

        </form>

    </div>

</main>

<?php

include __DIR__ . "/../layouts/footer.php";


?>