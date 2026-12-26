<?php



require __DIR__ . '/../config.php';
require __DIR__ . '/../includes/plantes.php';
require __DIR__ . '/../includes/stats.php';
require __DIR__ . '/../includes/categories.php';


$message = $_SESSION['message'] ?? '';
$erreur  = $_SESSION['erreur'] ?? '';
unset($_SESSION['message'], $_SESSION['erreur']);

$idCategorie = (int) ($_GET['categorie'] ?? 0);
$search      = $_GET['recherche'] ?? '';
$tri         = $_GET['tri'] ?? 'nom_asc';

if (!is_string($search)) { $search = ''; }
if (!is_string($tri))    { $tri = 'nom_asc'; }
$search = trim($search);


$optionsTri = [
    'nom_asc'    => 'Nom (A → Z)',
    'nom_desc'   => 'Nom (Z → A)',
    'prix_asc'   => 'Prix (croissant)',
    'prix_desc'  => 'Prix (décroissant)',
    'stock_asc'  => 'Stock (croissant)',
    'stock_desc' => 'Stock (décroissant)',
];

$plantes    = getPlantes($idCategorie, $search, $tri);
$categories = getCategories();

$nbReferences = getReference();
$unites = getTotalUnits();
$valeur = getInventoryValue();
$ca = getChiffreAffaires();


require __DIR__ . '/../templates/header.php';
?>

    <!-- Main dashboard content -->
    <main
      class="mx-auto grid max-w-[1440px] animate-rise gap-6 p-4 motion-reduce:animate-none lg:p-8"
    >

    <?php if ($message != ''): ?>
        <p class="rounded-lg border border-line bg-card px-4 py-3 text-ac"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>

      <?php if ($erreur != ''): ?>
        <p class="rounded-lg border border-line bg-card px-4 py-3 text-bad"><?= htmlspecialchars($erreur) ?></p>
      <?php endif; ?>

    
      <!-- Page title and weather section -->
      <section class="flex flex-wrap items-end justify-between gap-6">
        <div>
          <h1 class="font-serif text-[44px] leading-[1.1] tracking-[-0.02em]">
            Daily Nursery Overview
          </h1>
          <p class="mt-2 text-base leading-6 text-tx2">
             Nursery Stock, Orders, and Key Metrics
          </p>
          <a href="#inv" class="mt-4 inline-flex items-center gap-2 font-medium transition-colors hover:text-ac">View
            inventory <svg class="i">
              <use href="#arr" />
            </svg></a>
        </div>
    
      </section>

      <!-- Inventory statistics section -->
      <section class="flex flex-col gap-4 md:flex-row">
    <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
      <span class="text-tx2">Plant references</span>
      <b class="mt-2 block text-[32px] font-medium leading-none">
        <?= htmlspecialchars($nbReferences) ?>
      </b>
    </div>

    <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
      <span class="text-tx2">Total units</span>
      <b class="mt-2 block text-[32px] font-medium leading-none">
        <?= htmlspecialchars($unites) ?>
      </b>
    </div>

    <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
      <span class="text-tx2">Inventory value</span>
      <b class="mt-2 block text-[32px] font-medium leading-none">
        <span><?= htmlspecialchars(number_format($valeur, 2, ',', ' ')) ?></span><small class="ml-1 text-base font-normal text-tx3">DH</small>
      </b>
    </div>

    <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
      <span class="text-tx2">Revenue (delivered orders)</span>
      <b class="mt-2 block text-[32px] font-medium leading-none">
        <span><?= htmlspecialchars(number_format($ca, 2, ',', ' ')) ?></span><small class="ml-1 text-base font-normal text-tx3">DH</small>
      </b>
    </div>
  </section>

      <!--plants inventory sections-->
      <section id="inv" class="flex w-full flex-col gap-6">

              <!-- Plant inventory -->
              <div class="panel w-full ">

              
                <div class="flex items-center justify-between gap-4">
                  <h2 class="text-lg font-medium leading-6">Plant inventory</h2>
                  
                </div>

                
          <form method="get" action="/index.php#inv" class="mb-5 mt-4 flex flex-wrap gap-2">
          <label class="search min-w-[200px] flex-1 bg-card">
            <svg class="i"><use href="#search" /></svg>
            <input name="recherche" value="<?= htmlspecialchars($search) ?>"
                  placeholder="Rechercher par nom" aria-label="Rechercher une plante"
                  class="w-full bg-transparent text-tx outline-none" />
          </label>

          <select name="categorie" aria-label="Catégorie" class="field">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $categorie): ?>
              <option value="<?= htmlspecialchars($categorie['id']) ?>"
                <?php if ($categorie['id'] == $idCategorie) { echo 'selected'; } ?>>
                <?= htmlspecialchars($categorie['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <select name="tri" aria-label="Trier par" class="field">
            <?php foreach ($optionsTri as $valeurTri => $libelle): ?>
              <option value="<?= htmlspecialchars($valeurTri) ?>"
                <?php if ($valeurTri == $tri) { echo 'selected'; } ?>>
                <?= htmlspecialchars($libelle) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button type="submit"
                  class="inline-flex h-9 items-center rounded-lg bg-ac px-4 font-medium text-acfg">Filtrer</button>
                        </form>


                <!--plants container grid-->
      <?php if (count($plantes) == 0): ?>
      <p class="text-tx2">Aucune plante trouvée.</p>
    <?php else: ?>
      <div class="overflow-x-auto rounded-2xl border border-line bg-card">
        <table class="w-full min-w-[760px] table-fixed text-left">
          <thead>
            <tr class="border-b border-line text-tx2">
              <th class="px-6 py-3 font-medium">Nom</th>
              <th class="px-6 py-3 font-medium">Catégorie</th>
              <th class="w-32 px-6 py-3 text-right font-medium">Prix (DH)</th>
              <th class="w-36 px-6 py-3 text-right font-medium">Stock</th>
              <th class="w-60 px-6 py-3 text-right font-medium">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($plantes as $plante): ?>
              <tr class="border-b border-line last:border-b-0">
                <td class="px-6 py-3 align-middle"><?= htmlspecialchars($plante['nom']) ?></td>
                <td class="px-6 py-3 align-middle text-tx2"><?= htmlspecialchars($plante['categorie']) ?></td>
                <td class="px-6 py-3 text-right align-middle"><?= htmlspecialchars(number_format($plante['prix'], 2, ',', ' ')) ?></td>

                <?php if ($plante['stock_critique']): ?>
                  <td class="px-6 py-3 text-right align-middle font-medium text-bad">
                    <?= htmlspecialchars($plante['stock']) ?> <span class="ml-1 text-xs">critique</span>
                  </td>
                <?php else: ?>
                  <td class="px-6 py-3 text-right align-middle"><?= htmlspecialchars($plante['stock']) ?></td>
                <?php endif; ?>

                <td class="px-6 py-3 align-middle">
                  <div class="flex items-center justify-end gap-2">
                    <!-- Modifier : un simple lien vers le formulaire (la modification se fera en POST) -->
                    <a href="/modifier.php?id=<?= htmlspecialchars($plante['id']) ?>"
                       class="rounded-lg border border-line px-3 py-1 text-ac hover:bg-raised">Modifier</a>

                    <!-- Supprimer : un formulaire POST, avec une confirmation avant l'envoi -->
                    <form method="post" action="/supprimer.php" class="m-0"
                          onsubmit="return confirm('Supprimer cette plante ?');">
                      <input type="hidden" name="id" value="<?= htmlspecialchars($plante['id']) ?>">
                      <button type="submit"
                              class="rounded-lg border border-line px-3 py-1 text-bad hover:bg-raised">Supprimer</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

                
              </div>

          
            
           

      </section>

      <!-- Upcoming watering and gardening tip section -->
      <section class="grid gap-4 lg:grid-cols-2">
              <div class="strip">
                <svg class="i text-tx2"><use href="#cal" /></svg>
                <div>
                  <b class="block font-medium">Upcoming watering</b
                  ><span class="text-tx2">2 plants need watering soon</span>
                </div>
                <div class="ml-auto flex gap-2">
                  <img
                    src="https://images.unsplash.com/photo-1509587584298-0f3b3a3a1797?auto=format&fit=crop&w=600&q=80"
                    alt="Aloe Vera"
                    class="size-10 rounded-full object-cover"
                  /><img
                    src="https://images.unsplash.com/photo-1614594975525-e45190c55d0b?auto=format&fit=crop&w=600&q=80"
                    alt="Boston Fern"
                    class="size-10 rounded-full object-cover"
                  />
                </div>
              </div>
              <div class="strip">
                <svg class="i text-tx2"><use href="#bulb" /></svg>
                <div>
                  <b class="block font-medium">Gardening tip</b
                  ><span class="text-tx2"
                    >Water your plants in the morning for healthier growth</span
                  >
                </div>
              </div>
      </section>


    </main>
  </body>
</html>
