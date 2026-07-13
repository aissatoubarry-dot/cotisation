<?php

$page = "connexion";

include __DIR__ . "/../layouts/header.php";
?>


<main class="flex-1 flex justify-center items-center p-5">

    <div class="bg-white w-[360px] rounded-3xl shadow-xl p-8">


        <div class="flex justify-center">

            <div class="w-20 h-20 rounded-full bg-red-600 flex items-center justify-center text-white text-3xl">

                👤

            </div>

        </div>

        <h2 class="text-center text-3xl font-bold mt-5">

            Cotisations Classe

        </h2>

        <p class="text-center text-gray-500 mt-2">

            Connectez-vous à votre espace

        </p>


        <?php if (isset($erreur)) { ?>

            <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-5">

                <?= htmlspecialchars($erreur) ?>

            </div>

        <?php } ?>

        <form action="index.php?controller=auth&action=connexion" method="POST" class="mt-8">           
            <div>

                <label class="font-semibold">

                    Identifiant

                </label>

                <input
                    type="text"
                    name="login"
                    placeholder="Email ou téléphone"
                    class="w-full mt-2 border rounded-xl p-3 focus:border-red-500 outline-none">

            </div>

            <div class="mt-6">

                <label class="font-semibold">

                    Mot de passe

                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Mot de passe"
                    class="w-full mt-2 border rounded-xl p-3 focus:border-red-500 outline-none">

            </div>

            <button
                class="w-full bg-red-600 text-white rounded-xl py-3 mt-8 hover:bg-red-700">

                Se connecter

            </button>

        </form>

        <div class="text-center mt-8">

            <p class="text-gray-500">

                Pas encore de compte ?

            </p>

            <a href="#" class="text-red-600 font-bold">

                S'inscrire

            </a>

        </div>

    </div>

</main>

<?php



include __DIR__ . "/../layouts/footer.php";

?>