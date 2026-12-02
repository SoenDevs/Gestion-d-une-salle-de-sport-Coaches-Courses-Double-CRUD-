<?php ob_start() ?>

<h1>Modification</h1>
<?php if(!empty($error['global'])) : ?><p class="error"><?= $error['global'] ?></p><?php endif ?>

<form action="" method="post">
    <?php foreach ($course as $c) { ?>
    <?php if(!empty($error['title'])) : ?><p class="error"><?= $error['title'] ?></p><?php endif ?>
    <label for="title">Titre</label>
    <input type="text" name="title" value="<?= $c['title'] ?>">
    <?php if(!empty($error['room'])) : ?><p class="error"><?= $error['room'] ?></p><?php endif ?>
    <label for="room">Salle</label>
    <input type="text" name="room" value="<?= $c['room'] ?>">
    <?php if(!empty($error['duration'])) : ?><p class="error"><?= $error['duration'] ?></p><?php endif ?>
    <label for="duration_minutes">Durée</label>
    <input type="text" name="duration_minutes" value="<?= $c['duration_minutes'] ?>">
    <?php if(!empty($error['is_active'])) : ?><p class="error"><?= $error['is_active'] ?></p><?php endif ?>
    <label for="is_active">Cours actif :</label>
    <select name="is_active" id="is_active">
        <option value="1">Ouvert</option>
        <option value="0">Fermé</option>
    </select>
    <?php if(!empty($error['coach'])) : ?><p class="error"><?= $error['coach'] ?></p><?php endif ?>
    <label for="coach">Coach</label>
    <select name="coach" id="coach">
        <?php foreach ($coachsLs as $coachLs) : ?>
            <option value="<?= $coachLs['id'] ?>" <?php if ($coachLs['id'] == $c['coach_id']){ echo ' selected="selected"'; }?>><?= $coachLs['full_name'] ?> - <?= $coachLs['specialty'] ?></option>
        <?php endforeach ?>
    </select>
 
    <?php } ?>
    <input type="submit">
</form>

<?php
render('default', true, [
	'title' => 'Modifications',
	'css' => 'edit',
	'content' => ob_get_clean(),
]);
?>