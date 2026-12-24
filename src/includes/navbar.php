<header class="border-b border-line bg-white">
  <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-2 md:h-16 md:flex-nowrap md:px-6 md:py-0 lg:px-8">

    <!-- Logo -->
    <a href="#" class="flex items-center gap-2 text-lg font-extrabold">
      <span class="grid h-8 w-8 place-items-center rounded-lg bg-primary text-base text-white">S</span>
      SkillHub
    </a>

    <!-- Liens (2e ligne sur mobile). Lien actif: border-primary text-primary -->
    <nav aria-label="Navigation principale" class="order-last -mx-4 flex basis-[calc(100%+2rem)] overflow-x-auto border-t border-line px-4 md:order-none md:mx-0 md:ml-4 md:basis-auto md:border-0 md:px-0">
      <a href="#" class="flex h-11 items-center border-b-2 px-3 text-sm font-semibold md:h-auto border-transparent text-muted hover:text-ink">Tableau de bord</a>
      <a href="#" class="flex h-11 items-center border-b-2 px-3 text-sm font-semibold md:h-auto border-primary text-primary">Formations</a>
      <a href="#" class="flex h-11 items-center border-b-2 px-3 text-sm font-semibold md:h-auto border-transparent text-muted hover:text-ink">Ajouter</a>
    </nav>

    <!-- Recherche, notifications, profil -->
    <div class="ml-auto flex items-center gap-3">
      <form role="search" class="relative hidden lg:block">
        <label for="search" class="sr-only">Rechercher</label>
        <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4a7 7 0 100 14 7 7 0 000-14M16 16l5 5"/></svg>
        <input id="search" type="search" placeholder="Rechercher" class="h-10 w-60 rounded-lg border border-line bg-white pl-10 pr-3 text-sm placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
      </form>
      <button type="button" aria-label="Rechercher" class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas lg:hidden"><svg aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4a7 7 0 100 14 7 7 0 000-14M16 16l5 5"/></svg></button>
      <button type="button" aria-label="Notifications" class="grid h-10 w-10 place-items-center rounded-lg border border-line hover:bg-canvas"><svg aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 16V10a6 6 0 0112 0v6l2 2H4zM10 21h4"/></svg></button>
      <a href="#" class="flex items-center gap-3 rounded-lg p-1 hover:bg-canvas">
        <span class="grid h-9 w-9 place-items-center rounded-full bg-tint text-sm font-bold text-primary">AA</span>
        <span class="hidden text-left leading-tight lg:block">
          <span class="block text-sm font-bold">Amina Alaoui</span>
          <span class="block text-xs text-muted">Administratrice</span>
        </span>
      </a>
    </div>

  </div>
</header>