<?php

$page = "paiement";

include __DIR__ . "/../layouts/header.php";

?>

<main class="flex-1 p-5">

    <h2 class="text-3xl font-bold">

        Enregistrer un paiement

    </h2>

    <p class="text-gray-500 mt-1">

        Saisissez les informations du paiement.

    </p>

    <!-- Formulaire -->

    <div class="bg-white rounded-2xl shadow-lg p-6 mt-6">

        <form class="space-y-5">

            <!-- Apprenant -->

            <div>

                <label class="font-semibold">

                    Apprenant

                </label>

                <select
                    class="w-full border rounded-xl p-3 mt-2 outline-none focus:border-red-500">

                    <option>Choisir un apprenant</option>
                    <option>Awa Diop</option>
                    <option>Moussa Ndiaye</option>
                    <option>Fatou Sarr</option>

                </select>

            </div>

            <!-- Type -->

            <div>

                <label class="font-semibold">

                    Type de cotisation

                </label>

                <select
                    class="w-full border rounded-xl p-3 mt-2 outline-none focus:border-red-500">

                    <option>Hebdomadaire</option>
                    <option>Anniversaire</option>
                    <option>Décès</option>

                </select>

            </div>

            <!-- Montant -->

            <div>

                <label class="font-semibold">

                    Montant

                </label>

                <input
                    type="number"
                    placeholder="Entrer le montant"
                    class="w-full border rounded-xl p-3 mt-2 outline-none focus:border-red-500">

            </div>


            <div>

                <label class="font-semibold">

                    Date du paiement

                </label>

                <input
                    type="date"
                    class="w-full border rounded-xl p-3 mt-2 outline-none focus:border-red-500">

            </div>


            <div>

                <label class="font-semibold">

                    Observation

                </label>

                <textarea
                    rows="3"
                    placeholder="Ajouter une remarque..."
                    class="w-full border rounded-xl p-3 mt-2 outline-none focus:border-red-500"></textarea>

            </div>


            <button
                class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-xl">

                Enregistrer

            </button>

        </form>

    </div>

</main>

<?php

include __DIR__ . "/../layouts/footer.php";

?>