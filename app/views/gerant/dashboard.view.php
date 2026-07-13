<?php

$page = "dashboard";


include __DIR__ . "/../layouts/header.php";

?>



<main class="flex-1 p-5">

    <h2 class="text-3xl font-bold">

        Tableau de bord

    </h2>

    <p class="text-gray-500">

        Vue générale des cotisations

    </p>


    <div class="flex gap-6 mt-5">

        <div class="flex items-center gap-2">

            <div class="w-4 h-4 rounded bg-green-500"></div>

            <span>Payée</span>

        </div>

        <div class="flex items-center gap-2">

            <div class="w-4 h-4 rounded bg-red-500"></div>

            <span>Non payée</span>

        </div>

    </div>


    <div class="space-y-5 mt-6">


        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold text-xl">

                    Awa Diop

                </h3>

                <span class="font-bold">

                    3/4

                </span>

            </div>

            <div class="flex gap-2 mt-4">

                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-red-500"></div>

            </div>

        </div>


        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold text-xl">

                    Moussa Ndiaye

                </h3>

                <span class="font-bold">

                    2/4

                </span>

            </div>

            <div class="flex gap-2 mt-4">

                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-red-500"></div>
                <div class="w-8 h-8 rounded bg-red-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>

            </div>

        </div>


        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold text-xl">

                    Fatou Sarr

                </h3>

                <span class="font-bold">

                    4/4

                </span>

            </div>

            <div class="flex gap-2 mt-4">

                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>

            </div>

        </div>

        

        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold text-xl">

                    Ibrahima Ba

                </h3>

                <span class="font-bold">

                    1/4

                </span>

            </div>

            <div class="flex gap-2 mt-4">

                <div class="w-8 h-8 rounded bg-red-500"></div>
                <div class="w-8 h-8 rounded bg-red-500"></div>
                <div class="w-8 h-8 rounded bg-red-500"></div>
                <div class="w-8 h-8 rounded bg-red-500"></div>

            </div>

        </div>


        <div class="bg-white rounded-2xl shadow p-5">

            <div class="flex justify-between">

                <h3 class="font-bold text-xl">

                    Khady Fall

                </h3>

                <span class="font-bold">

                    4/4

                </span>

            </div>

            <div class="flex gap-2 mt-4">

                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>
                <div class="w-8 h-8 rounded bg-green-500"></div>

            </div>

        </div>

    </div>

</main>



<?php

include __DIR__ . "/../layouts/footer.php";

?>