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

<?php
render('index', true, []);