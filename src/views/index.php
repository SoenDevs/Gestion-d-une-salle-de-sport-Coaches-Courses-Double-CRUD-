<?php ob_start() ?>

<h1>Accueil</h1>

<h2>Création d'un cours</h2>
<?php if(!empty($error['global'])) : ?><p class="error"><?= $error['global'] ?></p><?php endif ?>

<form action="" method="post">
    <?php if(!empty($error['title'])) : ?><p class="error"><?= $error['title'] ?></p><?php endif ?>
    <label for="title" value="<?= $_POST['title'] ?? '' ?>">Titre du cours :</label>
    <input type="text" name="title" required>
    <?php if(!empty($error['room'])) : ?><p class="error"><?= $error['room'] ?></p><?php endif ?>
    <label for="room">Pièces ou ce déroule le cours :</label>
    <input type="text" name="room" required>
    <?php if(!empty($error['duration'])) : ?><p class="error"><?= $error['duration'] ?></p><?php endif ?>
    <label for="duration_minutes">Duration (minutes) :</label>
    <input type="text" name="duration_minutes" required>
    <?php if(!empty($error['is_active'])) : ?><p class="error"><?= $error['is_active'] ?></p><?php endif ?>
    <label for="is_active">Cours actif :</label>
    <select name="is_active" id="is_active">
        <option value="1">Ouvert</option>
        <option value="0">Fermé</option>
    </select>
    <?php if(!empty($error['coach'])) : ?><p class="error"><?= $error['coach'] ?></p><?php endif ?>
    <label for="coach">Coach :</label>
    <select name="coach" id="coach">
        <?php foreach ($coachsLs as $coachLs) : ?>
            <option value="<?= $coachLs['id'] ?>"><?= $coachLs['full_name'] ?></option>
        <?php endforeach ?>
    </select>
    <input type="submit" value="Envoyé !">
</form>
<h2>Cours existant</h2>
<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Salle</th>
            <th>Duration</th>
            <th>Statut</th>
            <th>Coach</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <?php foreach ($allCourse as $course) : ?>
            <td><?= $course['title'] ?></td>
            <td><?= $course['room'] ?></td>
            <td><?= $course['duration_minutes'] ?></td>
            <?php if($course['is_active']== 1) {?> <td>Ouvert</td> <?php }else { ?><td>Fermé</td><?php }?>
            <td><?= $course['full_name'] ?> - <?= $course['specialty'] ?></td>
            <td>
                <a href="edit?id=<?=$course['id'] ?>">Modifier</a>
                <a href="delete" onclick="return alert('Etes vous sur de vouloir supprimer <?= $course['title'] ?>')">Supprimer</a>
            </td>
            <?php endforeach ?>
        </tr>
    </tbody>
</table>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>