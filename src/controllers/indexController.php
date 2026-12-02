<?php

$cours = new Models\Cours();
$coach = new Models\Coach();
$error = [];

$coachsLs = $coach->getAll();
$allCourse = $cours->getAll();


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
		if ($cours->addCours()) {
			redirectTo('/');
		} else {
			$error['global'] = 'Echec de l\'enregistrement';
		}
	}
}

render('index', false, [
	'error' => $error,
	'coachsLs' => $coachsLs,
	'allCourse' => $allCourse
]);
