<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Formulaire de saisie de tournée</h1>
    <form action="/tourner/save" method="post">
    <br>
        
        <label for="date debut">date debut</label>
        <input type="datetime-local" id="dated" name="dated" required>
        
        <br>
        
        <label for="date fin">date fin</label>
        <input type="datetime-local" id="datef" name="datef" required>
        
        <br>
        
        <Label for="Livreur">Livreur</Label>
        <select name="livreur" id="livreur">
         <?php if (!empty($livreur)) { ?>
             <?php foreach ($livreur as $livre) { ?>
                 <option value="<?= htmlspecialchars((string) $livre['id']) ?>">
                     <?= htmlspecialchars((string) ($livre['nom'] ?? '') . ' ' . ($livre['prenom'] ?? '')) ?>
                     </option>
                     <?php } ?>
                     <?php } ?>
                    </select>
        <br>

        <label for="moto">Moto</label>
        <select name="moto" id="moto">
        <?php if (!empty($moto)) { ?>
             <?php foreach ($moto as $mo) { ?>
                 <option value="<?= htmlspecialchars((string) $mo['id']) ?>">
                     <?= htmlspecialchars((string) ($mo['marque'] ?? ''))?>
                </option>
            <?php } ?>
        <?php } ?>
        </select>
        <br>
        <br>
        <label for="Zone">Zone</label>
        <select name="zone" id="zone">
        <?php if (!empty($zone)) { ?>
             <?php foreach ($zone as $zone) { ?>
                 <option value="<?= htmlspecialchars((string) $zone['id']) ?>">
                     <?= htmlspecialchars((string) ($zone['nom_zone'] ?? ''))?>
                </option>
            <?php } ?>
        <?php } ?>
        </select>
        <br>
        <label for="depot">Depot</label>
        <select name="depot" id="depot">
        <?php if (!empty($depot)) { ?>
             <?php foreach ($depot as $d) { ?>
                 <option value="<?= htmlspecialchars((string) $d['id']) ?>">
                     <?= htmlspecialchars((string) ($d['nom_depot'] ?? ''))?>
                </option>
            <?php } ?>
        <?php } ?>
        </select>
        <br>
        <label for="Recette">Recette</label>
        <input type="number" name="recette" id="">
        <br>
        
        <label for="Recette">Carburant</label>
        <input type="number" name="carburant" id="">
        <br>
        
        <button type="submit">Valider</button>
    </form>
</body>
</html>