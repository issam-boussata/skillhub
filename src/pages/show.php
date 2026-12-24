<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/function_getFormations.php';

$id = $_GET['id'] ?? null;
$formation = getFormationById($pdo, $id) ;


if ($formation === false) {
    require_once __DIR__ . '/../includes/formation_introuvable.php' ;
    exit() ;
}

?>
<!-- ========== EN-TÊTE ========== -->
<main class="mx-auto max-w-7xl px-4 py-8 md:px-6 lg:px-8 space-y-6">

    <div class="flex flex-wrap items-start gap-4">
        <div>
            <nav aria-label="Fil d'Ariane" class="mb-1 text-sm text-muted">
                <a href="#" class="hover:text-ink">Formations</a> / <?= htmlspecialchars($formation['titre']) ?>
            </nav>
            <h1 class="text-[28px] font-extrabold leading-9"><?= htmlspecialchars($formation['titre']) ?></h1>
        </div>
        <div class="ml-auto flex gap-3">
            <a href="#"
                class="inline-flex h-10 items-center gap-2 rounded-lg border border-line bg-white px-4 text-sm font-semibold hover:bg-canvas">
                <svg aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M4 20l4-1L19 8l-3-3L5 16z" />
                </svg>
                Modifier
            </a>
            <button type="button"
                class="inline-flex h-10 items-center gap-2 rounded-lg bg-[#C4323F] px-4 text-sm font-semibold text-white hover:bg-[#A92835]">
                <svg aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                </svg>
                Supprimer
            </button>
        </div>
    </div>
    <!-- ========== IMAGE ========== -->
    <img src="<?= htmlspecialchars($formation['imagee']) ?>" alt="UI/UX Design avec Figma"
        class="h-56 w-full rounded-xl object-cover md:h-80">

    <div class="grid gap-4 lg:grid-cols-2">

        <!-- ========== DESCRIPTION ET FORMATEUR ========== -->
        <section class="space-y-4 rounded-xl border border-line bg-white p-5 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-tint px-2.5 py-0.5 text-xs font-bold text-[#2F3DAE]">Design</span>
                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold bg-ok-bg text-ok-fg">Disponible</span>
            </div>
            <h2 class="text-lg font-bold">Description</h2>
            <p><?= htmlspecialchars($formation['descriptions']) ?></p>
            <h2 class="text-lg font-bold">Formateur</h2>
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-full bg-tint font-bold text-primary"><?= htmlspecialchars($formation['formateur_nom'][0] . " " . $formation['formateur_prenom'][0]) ?></span>
                <p class="leading-tight"><span class="block font-bold"><?= htmlspecialchars($formation['formateur_nom'] . " " . $formation['formateur_prenom']) ?></span></p>
            </div>
        </section>

        <!-- ========== INFORMATIONS ========== -->
        <section class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <h2 class="mb-2 text-lg font-bold">Informations</h2>
            <dl class="divide-y divide-line">
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-muted">Niveau</dt>
                    <dd class="font-bold"><?= htmlspecialchars($formation['niveau']) ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-muted">Durée</dt>
                    <dd class="font-bold"><?= htmlspecialchars($formation['duree']) ?> H</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-muted">Prix</dt>
                    <dd class="font-bold"><?= htmlspecialchars($formation['prix']) ?> DH</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-muted">Date de début</dt>
                    <dd class="font-bold"><?= htmlspecialchars($formation['date_debut']) ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-muted">Places</dt>
                    <dd class="font-bold"><?= htmlspecialchars($formation['place']) ?> places</dd>
                </div>
            </dl>
        </section>

    </div>
</main>

