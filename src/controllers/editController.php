<?php

$cours = new Models\Cours();
$coach = new Models\Coach();
$error = [];

$coachsLs = $coach->getAll();
$cours->setId($_GET['id']);
$course = $cours->get();

if (!empty($_POST)) {
	try {
		$cours->setTitle($_POST['title']);
	} catch (\Exception $e) {
		$error['title'] = $e->getMessage();
	}
	try {
		$cours->setRoom($_POST['room']);
	} catch (\Exception $e) {
		$error['room'] = $e->getMessage();
	}
	try {
		$cours->setStatut($_POST['is_active']);
	} catch (\Exception $e) {
		$error['is_active'] = $e->getMessage();
	}
	try {
		$cours->setDuration($_POST['duration_minutes']);
	} catch (\Exception $e) {
		$error['duration'] = $e->getMessage();
	}
	try {
		$cours->setCoach($_POST['coach']);
	} catch (\Exception $e) {
		$error['coach'] = $e->getMessage();
	}

	if (empty($error)) {
		if ($cours->updateCours()) {
			redirectTo('edit');
		} else {
			$error['global'] = 'Echec de l\'enregistrement';
		}
	}
}

render('edit', false, [
	'error' => $error,
	'coachsLs' => $coachsLs,
	'course' => $course,
]);
