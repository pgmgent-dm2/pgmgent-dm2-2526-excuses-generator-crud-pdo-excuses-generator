<?php foreach($errors as $error) : ?>
  <p style="color: red">
    <?php echo $error; ?>
  </p>
<?php endforeach; ?>
<form method="post">
  <?php /* 
  <div>
    <label>
      Categorie<br>
      <select name="category">
        <!-- TODO: vul hier de categorieën in -->
      </select>
    </label>
  </div>
  */ ?>

  <div style="margin-top: 10px;">
    <label>
      Excuus (tekst)<br>
      <input type="text" name="text" value="<?= $excuse['value'] ?? ""; ?>" style="width: 100%; padding: 8px;">
    </label>
  </div>

  <div style="margin-top: 10px;">
    <label>
      Geloofwaardigheid (1–10)<br>
      <input type="number" min="1" max="10" name="credibility" value="<?= $excuse['credibility'] ?? ""; ?>">
    </label>
  </div>

  <div style="margin-top: 16px;">
    <button type="submit">Opslaan</button>
    <a href="/?action=list">Annuleer</a>
  </div>
</form>
