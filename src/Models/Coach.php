<?php

namespace Models;

use Exception;
use PDO;

class Coach extends Database
{
	private $id;
	private $full_name;
	private $specialty;
	
	public function getAll()
	{
        $queryExecute = $this->db->prepare("SELECT `id`, `full_name`, `specialty` FROM `coach` WHERE 1");    
    	$queryExecute->execute();
        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}
}
