<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/plantes.php';
require_once __DIR__ . '/../includes/categories.php';
require_once __DIR__ . '/../includes/validation.php';


if($_SERVER['REQUEST_METHOD']=== 'POST'){
    $id = (int) lirePost('id');
}else{
    $id = (int) ($_GET['id'] ?? 0);
}

$plante = getPlante($id);

if($plante === null){
    $_SESSION['erreur'] = 'plante doesnt exist';

    header('Location: /index.php');
    exit;
}

$categories = getCategories();
$erreurs = [];


$nom = $plante['nom'];
$prix = $plante['prix'];
$stock = $plante['stock'];
$seuil = $plante['seuil_alerte'];
$idCategorie = $plante['id_categorie'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = lirePost('nom');
    $prix = lirePost('prix');
    $stock = lirePost('stock');
    $seuil = lirePost('seuil');
    $idCategorie = lirePost('categorie');

    $erreur = validerPlantes($nom , $prix , $stock , $seuil, $idCategorie, $categories);

    if(count($erreur) == 0){
        updatePlante(
            $id, $nom , str_replace(',', '.' , $prix), (int) $stock, (int) $seuil, (int) $idCategorie 
        );

        $_SESSION['message'] = 'Plante updated succesfully.';
        header('Location: /index.php');
        exit;
    }
}



$titre = 'Modifier la plante · FloraDesk';
require_once __DIR__ . '/../templates/header.php';
?>

    <main class="mx-auto grid max-w-2xl gap-6 p-4 lg:p-8">
      <h1 class="font-serif text-[36px] leading-[1.1] tracking-[-0.02em]">Modifier la plante</h1>

      <form method="post" action="/modifier.php" class="grid gap-5 rounded-2xl border border-line bg-card p-6">

        <!-- L'id de la plante, pour savoir laquelle modifier -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <label class="grid gap-1 text-tx2">Nom
          <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>"
                 class="h-10 rounded-lg border border-line bg-card px-3 text-tx outline-none focus:border-ac">
          <?php if (isset($erreurs['nom'])): ?>
            <p class="text-xs text-bad"><?= htmlspecialchars($erreurs['nom']) ?></p>
          <?php endif; ?>
        </label>

        <label class="grid gap-1 text-tx2">Catégorie
          <select name="categorie"
                  class="h-10 rounded-lg border border-line bg-card px-3 text-tx outline-none focus:border-ac">
            <option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $categorie): ?>
              <option value="<?= htmlspecialchars($categorie['id']) ?>"
                <?php if ($categorie['id'] == $idCategorie) { echo 'selected'; } ?>>
                <?= htmlspecialchars($categorie['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($erreurs['categorie'])): ?>
            <p class="text-xs text-bad"><?= htmlspecialchars($erreurs['categorie']) ?></p>
          <?php endif; ?>
        </label>

        <div class="grid gap-5 sm:grid-cols-3">
          <label class="grid content-start gap-1 text-tx2">Prix (DH)
            <input type="text" name="prix" value="<?= htmlspecialchars($prix) ?>"
                   class="h-10 rounded-lg border border-line bg-card px-3 text-tx outline-none focus:border-ac">
            <?php if (isset($erreurs['prix'])): ?>
              <p class="text-xs text-bad"><?= htmlspecialchars($erreurs['prix']) ?></p>
            <?php endif; ?>
          </label>

          <label class="grid content-start gap-1 text-tx2">Stock
            <input type="text" name="stock" value="<?= htmlspecialchars($stock) ?>"
                   class="h-10 rounded-lg border border-line bg-card px-3 text-tx outline-none focus:border-ac">
            <?php if (isset($erreurs['stock'])): ?>
              <p class="text-xs text-bad"><?= htmlspecialchars($erreurs['stock']) ?></p>
            <?php endif; ?>
          </label>

          <label class="grid content-start gap-1 text-tx2">Seuil d'alerte
            <input type="text" name="seuil" value="<?= htmlspecialchars($seuil) ?>"
                   class="h-10 rounded-lg border border-line bg-card px-3 text-tx outline-none focus:border-ac">
            <?php if (isset($erreurs['seuil'])): ?>
              <p class="text-xs text-bad"><?= htmlspecialchars($erreurs['seuil']) ?></p>
            <?php endif; ?>
          </label>
        </div>

        <div class="mt-2 flex justify-end gap-2">
          <a href="/index.php"
             class="inline-flex h-10 items-center rounded-lg px-4 text-tx2 hover:bg-raised">Annuler</a>
          <button type="submit"
                  class="inline-flex h-10 items-center rounded-lg bg-ac px-5 font-medium text-acfg hover:brightness-110">Enregistrer</button>
        </div>
      </form>
    </main>
  </body>
</html>