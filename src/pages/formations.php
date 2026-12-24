<?php

    require_once __DIR__ . '/../config/db.php' ;
    


    $stmt = $pdo->query(
        'SELECT formations.* , formateurs.* , categories.* 
        FROM formations 
        INNER JOIN formateurs 
        ON formations.formateur_id = formateurs.id 
        INNER JOIN categories 
        ON formations.categorie_id = categories.id ; '
    ) ;

    $formations = $stmt->fetchAll() ;


?>

<main class="mx-auto max-w-7xl px-4 py-8 md:px-6 lg:px-8 space-y-6">
    
<!-- ========== HEADER ========== -->
<div class="flex flex-wrap items-start gap-4">
    <div>
    <h1 class="text-[28px] font-extrabold leading-9">Catalogue des formations</h1>
    <p class="text-muted">Gérez, filtrez et mettez à jour vos formations.</p>
    </div>
    <a href="#"
    class="ml-auto inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover active:bg-primary-active">
    <svg aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2">
        <path d="M12 5v14M5 12h14" />
    </svg>
    Ajouter une formation
    </a>
</div>

<!-- ========== FILTRES ========== -->
<form class="flex flex-wrap gap-3">
    <label class="sr-only" for="q">Rechercher une formation</label>
    <input id="q" type="search" placeholder="Rechercher une formation"
    class="h-10 min-w-[200px] flex-1 rounded-lg border border-line bg-white px-3 text-sm placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    <label class="sr-only" for="Catégorie">Catégorie</label><select id="Catégorie"
    class="h-10 rounded-lg border border-line bg-white px-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    <option>Toutes les catégories</option>
    <option>Web Development</option>
    <option>Design</option>
    <option>Digital Marketing</option>
    <option>Data</option>
    <option>Management</option>
    </select>
    <label class="sr-only" for="Niveau">Niveau</label><select id="Niveau"
    class="h-10 rounded-lg border border-line bg-white px-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    <option>Tous les niveaux</option>
    <option>Débutant</option>
    <option>Intermédiaire</option>
    <option>Avancé</option>
    </select>
    <label class="sr-only" for="Statut">Statut</label><select id="Statut"
    class="h-10 rounded-lg border border-line bg-white px-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    <option>Tous les statuts</option>
    <option>Disponible</option>
    <option>Complet</option>
    <option>Bientôt</option>
    </select>
    <label class="sr-only" for="Tri">Tri</label><select id="Tri"
    class="h-10 rounded-lg border border-line bg-white px-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
    <option>Trier : date de début</option>
    <option>Prix croissant</option>
    <option>Prix décroissant</option>
    <option>Titre A–Z</option>
    </select>
</form>

<!-- ========== LISTE DES FORMATIONS ========== -->
<section aria-label="Formations" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

<?php  
foreach($formations as $formation): ?>

<article class="flex flex-col gap-3 rounded-xl border border-line bg-white p-3.5 shadow-sm">
    <img src= " <?= htmlspecialchars($formation['imagee']) ; ?> "  alt=" <?= htmlspecialchars($formation['titre']) ; ?> "
    class="h-36 w-full rounded-lg object-cover">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-tint px-2.5 py-0.5 text-xs font-bold text-[#2F3DAE]"><?= htmlspecialchars($formation['titre']) ; ?></span>
        <span class="ml-auto rounded-full px-2.5 py-0.5 text-xs font-bold bg-ok-bg text-ok-fg"><?= htmlspecialchars($formation['statut']) ; ?></span>
    </div>
    <h3 class="font-bold leading-snug"><?=  htmlspecialchars($formation['titre'])  ?>  </h3>
    <ul class="space-y-0.5 text-sm text-muted">
            <li>Formateur : <?= htmlspecialchars($formation['nom']) ?> </li>
            <li>niveau : <?= htmlspecialchars($formation['niveau']) ?> </li>
            <li>Intermédiaire, <?= htmlspecialchars($formation['duree']) ?> h</li>
            <li>Début le <?= htmlspecialchars($formation['date_debut']) ?>, <?= htmlspecialchars($formation['place']) ?> places</li>
        </ul>
        <p> <?= htmlspecialchars($formation['titre']) ?> </p>
        <div class="mt-auto flex items-center gap-2">
            <p class="mr-auto text-lg font-extrabold"><?= htmlspecialchars($formation['prix'])  ?> DH</p>
            <a href="#" aria-label="Voir Développement Web Full Stack"
            class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 100 6 3 3 0 000-6" />
        </svg></a>
        <a href="#" aria-label="Modifier Développement Web Full Stack"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
        aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2">
        <path d="M4 20l4-1L19 8l-3-3L5 16z" />
    </svg></a>
    <a href="#" aria-label="Supprimer Développement Web Full Stack"
    class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas hover:text-[#C4323F]"><svg
    aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="2">
    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
</svg></a>
</div>
</article>
<?php endforeach   ; ?>
<!-- 
    <article class="flex flex-col gap-3 rounded-xl border border-line bg-white p-3.5 shadow-sm">
    <img src="https://placehold.co/600x280/DFE3F6/3A427A?text=Formation" alt="UI/UX Design avec Figma"
        class="h-36 w-full rounded-lg object-cover">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-tint px-2.5 py-0.5 text-xs font-bold text-[#2F3DAE]">Design</span>
        <span class="ml-auto rounded-full px-2.5 py-0.5 text-xs font-bold bg-ok-bg text-ok-fg">Disponible</span>
    </div>
    <h3 class="font-bold leading-snug">UI/UX Design avec Figma</h3>
    <ul class="space-y-0.5 text-sm text-muted">
        <li>Formateur : Salma Benali</li>
        <li>Débutant, 60 h</li>
        <li>Début le 18 janv. 2027, 12 places</li>
    </ul>
    <div class="mt-auto flex items-center gap-2">
        <p class="mr-auto text-lg font-extrabold">3800 DH</p>
        <a href="#" aria-label="Voir UI/UX Design avec Figma"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 100 6 3 3 0 000-6" />
        </svg></a>
        <a href="#" aria-label="Modifier UI/UX Design avec Figma"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 20l4-1L19 8l-3-3L5 16z" />
        </svg></a>
        <a href="#" aria-label="Supprimer UI/UX Design avec Figma"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas hover:text-[#C4323F]"><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
        </svg></a>
    </div>
    </article>

    <article class="flex flex-col gap-3 rounded-xl border border-line bg-white p-3.5 shadow-sm">
    <img src="https://placehold.co/600x280/DFE3F6/3A427A?text=Formation" alt="Marketing digital et SEO"
        class="h-36 w-full rounded-lg object-cover">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-tint px-2.5 py-0.5 text-xs font-bold text-[#2F3DAE]">Digital Marketing</span>
        <span class="ml-auto rounded-full px-2.5 py-0.5 text-xs font-bold bg-bad-bg text-bad-fg">Complet</span>
    </div>
    <h3 class="font-bold leading-snug">Marketing digital et SEO</h3>
    <ul class="space-y-0.5 text-sm text-muted">
        <li>Formateur : Karim Tazi</li>
        <li>Débutant, 45 h</li>
        <li>Début le 1 févr. 2027, 0 places</li>
    </ul>
    <div class="mt-auto flex items-center gap-2">
        <p class="mr-auto text-lg font-extrabold">2900 DH</p>
        <a href="#" aria-label="Voir Marketing digital et SEO"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 100 6 3 3 0 000-6" />
        </svg></a>
        <a href="#" aria-label="Modifier Marketing digital et SEO"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 20l4-1L19 8l-3-3L5 16z" />
        </svg></a>
        <a href="#" aria-label="Supprimer Marketing digital et SEO"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas hover:text-[#C4323F]"><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
        </svg></a>
    </div>
    </article>

    <article class="flex flex-col gap-3 rounded-xl border border-line bg-white p-3.5 shadow-sm">
    <img src="https://placehold.co/600x280/DFE3F6/3A427A?text=Formation" alt="Analyse de données avec Python"
        class="h-36 w-full rounded-lg object-cover">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-tint px-2.5 py-0.5 text-xs font-bold text-[#2F3DAE]">Data</span>
        <span class="ml-auto rounded-full px-2.5 py-0.5 text-xs font-bold bg-ok-bg text-ok-fg">Disponible</span>
    </div>
    <h3 class="font-bold leading-snug">Analyse de données avec Python</h3>
    <ul class="space-y-0.5 text-sm text-muted">
        <li>Formateur : Nadia Chraibi</li>
        <li>Intermédiaire, 80 h</li>
        <li>Début le 8 févr. 2027, 15 places</li>
    </ul>
    <div class="mt-auto flex items-center gap-2">
        <p class="mr-auto text-lg font-extrabold">5200 DH</p>
        <a href="#" aria-label="Voir Analyse de données avec Python"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 100 6 3 3 0 000-6" />
        </svg></a>
        <a href="#" aria-label="Modifier Analyse de données avec Python"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 20l4-1L19 8l-3-3L5 16z" />
        </svg></a>
        <a href="#" aria-label="Supprimer Analyse de données avec Python"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas hover:text-[#C4323F]"><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
        </svg></a>
    </div>
    </article>

    <article class="flex flex-col gap-3 rounded-xl border border-line bg-white p-3.5 shadow-sm">
    <img src="https://placehold.co/600x280/DFE3F6/3A427A?text=Formation" alt="Management de projet Agile"
        class="h-36 w-full rounded-lg object-cover">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-tint px-2.5 py-0.5 text-xs font-bold text-[#2F3DAE]">Management</span>
        <span class="ml-auto rounded-full px-2.5 py-0.5 text-xs font-bold bg-warn-bg text-warn-fg">Bientôt</span>
    </div>
    <h3 class="font-bold leading-snug">Management de projet Agile</h3>
    <ul class="space-y-0.5 text-sm text-muted">
        <li>Formateur : Omar Idrissi</li>
        <li>Avancé, 35 h</li>
        <li>Début le 15 févr. 2027, 20 places</li>
    </ul>
    <div class="mt-auto flex items-center gap-2">
        <p class="mr-auto text-lg font-extrabold">4200 DH</p>
        <a href="#" aria-label="Voir Management de projet Agile"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 100 6 3 3 0 000-6" />
        </svg></a>
        <a href="#" aria-label="Modifier Management de projet Agile"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 20l4-1L19 8l-3-3L5 16z" />
        </svg></a>
        <a href="#" aria-label="Supprimer Management de projet Agile"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas hover:text-[#C4323F]"><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
        </svg></a>
    </div>
    </article>

    <article class="flex flex-col gap-3 rounded-xl border border-line bg-white p-3.5 shadow-sm">
    <img src="https://placehold.co/600x280/DFE3F6/3A427A?text=Formation" alt="Machine Learning appliqué"
        class="h-36 w-full rounded-lg object-cover">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-tint px-2.5 py-0.5 text-xs font-bold text-[#2F3DAE]">Data</span>
        <span class="ml-auto rounded-full px-2.5 py-0.5 text-xs font-bold bg-ok-bg text-ok-fg">Disponible</span>
    </div>
    <h3 class="font-bold leading-snug">Machine Learning appliqué</h3>
    <ul class="space-y-0.5 text-sm text-muted">
        <li>Formateur : Nadia Chraibi</li>
        <li>Avancé, 90 h</li>
        <li>Début le 1 mars 2027, 10 places</li>
    </ul>
    <div class="mt-auto flex items-center gap-2">
        <p class="mr-auto text-lg font-extrabold">7400 DH</p>
        <a href="#" aria-label="Voir Machine Learning appliqué"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 100 6 3 3 0 000-6" />
        </svg></a>
        <a href="#" aria-label="Modifier Machine Learning appliqué"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas "><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 20l4-1L19 8l-3-3L5 16z" />
        </svg></a>
        <a href="#" aria-label="Supprimer Machine Learning appliqué"
        class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas hover:text-[#C4323F]"><svg
            aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
        </svg></a>
    </div>
    </article> -->

</section>

<!-- ========== PAGINATION ========== -->
<!-- <nav aria-label="Pagination" class="flex items-center gap-2">
    <p class="mr-auto text-sm text-muted">Page 1 sur 1</p>
    <button type="button"
    class="h-10 rounded-lg border border-line bg-white px-4 text-sm font-semibold hover:bg-canvas disabled:opacity-50"
    disabled>Précédent</button>
    <button type="button" aria-current="page"
    class="h-10 rounded-lg bg-primary px-4 text-sm font-semibold text-white">1</button>
    <button type="button"
    class="h-10 rounded-lg border border-line bg-white px-4 text-sm font-semibold hover:bg-canvas disabled:opacity-50"
    disabled>Suivant</button>
</nav> -->

</main>