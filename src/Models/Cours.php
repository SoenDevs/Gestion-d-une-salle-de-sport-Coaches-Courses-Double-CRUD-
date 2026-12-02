<?php

namespace Models;

use Exception;
use PDO;

class Cours extends Database
{
	private $id;
	private $title;
	private $room;
	private $duration_minutes;
	private $is_active;
	private $coach_id;

	public function setId(int $value)
	{
	    if (empty($value)) throw new Exception("l'id est nécessaire");
	    $this->id = htmlspecialchars($value);
	}
	
	public function getAll()
	{
	    $queryExecute = $this->db->prepare("SELECT c.*, h.full_name, h.specialty FROM course c JOIN coach h ON c.coach_id = h.id");    
    	$queryExecute->execute();
        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
    }
    
	public function get()
	{
	    $queryExecute = $this->db->prepare("SELECT c.*, h.full_name, h.specialty 
					FROM course c
					JOIN coach h
					ON c.coach_id = h.id WHERE c.id = :id");    
   		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_STR);
    	$queryExecute->execute();
        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
    }
	
	public function setTitle($value)
	{
		if (empty($value)) throw new Exception("Le titre du cours n'est pas facultatif.");
		if (\strlen($value) < 10 || \strlen($value) > 150) throw new Exception('le titre ne peut-être supèrieur à 150 charactère & infèrieur à 10.');
		if (!preg_match('/^[a-zA-Z]+$/', $value)) throw new Exception("Le titre peut uniquement comporter des lettres.");

		$this->title = htmlspecialchars($value);
	}
	
	public function setRoom($value)
	{
		if (empty($value)) throw new Exception("Numéro de salle non facultative");
		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception("Le Statut soit être ouvert ou bien fermé.");

		$this->room = htmlspecialchars($value);
	}
	
	public function setStatut($value)
	{
		if (empty($value)) throw new Exception("Statut de salle non facultatif");
		if (!preg_match('/^[0||1]+$/', $value)) throw new Exception("Le Statut soit être ouvert ou bien fermé.");

		$this->is_active = htmlspecialchars($value);
	}
	
	public function setCoach($value)
	{
		if (empty($value)) throw new Exception("Le coach n'est pas facultatif.");
		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception("Le coach peut uniquement comporter des lettres.");

		$this->coach_id = htmlspecialchars($value);
	}
	
	public function setDuration($value)
	{
		if (empty($value)) throw new Exception("La durée n'est pas facultatif.");
		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception("La durée peut uniquement comporter des chiffres.");

		$this->duration_minutes = htmlspecialchars($value);
	}

	public function addCours()
	{
		$queryExecute = $this->db->prepare("INSERT INTO `course`(`title`, `room`, `duration_minutes`, `is_active`, `coach_id`) 
		    VALUES (:title,:room,:duration_minutes,:is_active,:coach_id)");

		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':room', $this->room, PDO::PARAM_INT);
		$queryExecute->bindValue(':duration_minutes', $this->duration_minutes, PDO::PARAM_INT);
		$queryExecute->bindValue(':is_active', $this->is_active, PDO::PARAM_INT);
		$queryExecute->bindValue(':coach_id', $this->coach_id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
	
	public function updateCours()
	{
		$queryExecute = $this->db->prepare("UPDATE `course` SET `title` = :title, `room` = :room, `duration_minutes` = :duration_minutes, `is_active` = :is_active, `coach_id` = :coach_id 
		                                    WHERE id = :id");

		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':room', $this->room, PDO::PARAM_INT);
		$queryExecute->bindValue(':duration_minutes', $this->duration_minutes, PDO::PARAM_INT);
		$queryExecute->bindValue(':is_active', $this->is_active, PDO::PARAM_INT);
		$queryExecute->bindValue(':coach_id', $this->coach_id, PDO::PARAM_INT);
		$queryExecute->bindValue(':id', $this->coach_id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}
