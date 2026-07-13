<footer class="bg-slate-900 h-20">

    <div class="flex justify-around items-center h-full text-xs">

        <a href="index.php?controller=gerant&action=dashboard"      
              class="flex flex-col items-center <?= $page == 'dashboard' ? 'text-red-500' : 'text-gray-300' ?>">
            <span class="text-lg">🏠</span>
            <span>Tableau de bord</span>

        </a>

        <a href="index.php?controller=gerant&action=paiement"      
                class="flex flex-col items-center <?= $page == 'paiement' ? 'text-red-500' : 'text-gray-300' ?>">

            <span class="text-lg">💳</span>
            <span>Paiements</span>

        </a>

        <a href="index.php?controller=gerant&action=campagne"        
              class="flex flex-col items-center <?= $page == 'campagne' ? 'text-red-500' : 'text-gray-300' ?>">

            <span class="text-lg">📢</span>
            <span>Campagnes</span>

        </a>

        <a href="index.php?controller=coach&action=audit"         
             class="flex flex-col items-center <?= $page == 'audit' ? 'text-red-500' : 'text-gray-300' ?>">

            <span class="text-lg">📊</span>
            <span>Audit</span>

        </a>

        <a href="index.php?controller=gerant&action=profil"          
             class="flex flex-col items-center <?= $page == 'compte' ? 'text-red-500' : 'text-gray-300' ?>">

            <span class="text-lg">👤</span>
            <span>Mon compte</span>

        </a>

    </div>

</footer>

</div>

<script src="/js/script.js"></script>

</body>

</html>