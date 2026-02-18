<!-- @TODO: filters en zoekfunctie toevoegen -->
<table>
  <thead>
    <tr>
      <th>ID</th>
      <!-- <th>Categorie</th> -->
      <th>Excuus</th>
      <th>Geloofwaardigheid</th>
      <th>Acties</th>
    </tr>
  </thead>
  <tbody>
    <!-- @TODO: hier de excuses uit de database tonen -->
    <?php foreach($excuses as $excuse) : ?>
      <tr>
        <td><?= $excuse['id'] ?></td>
        <td><?= $excuse['value'] ?></td>
        <td><?= $excuse['credibility'] ?></td>
        <td>
          <a href="/?action=edit&id=<?= $excuse['id'] ?>">Bewerk</a>
          <a href="/?action=delete&id=<?= $excuse['id'] ?>">🗑️</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
