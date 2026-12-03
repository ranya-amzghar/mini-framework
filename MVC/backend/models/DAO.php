<?php

require_once __DIR__ . '/../config/config.php';

class SectionDAO {

    protected $db;

    public function __construct() {

        $this->db = Database::getConnection();
    }

    // SHOW SECTIONS
    public function getSections() {

        try {

            $sql = "SELECT * FROM sections";

            $stmt = $this->db->prepare($sql);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            throw new Exception(
                "Cannot retrieve sections: " . $e->getMessage()
            );
        }
    }

    // ADD SECTION
    public function addSection($section) {

        try {

            $sql = "INSERT INTO sections
                    (nom, description, couleur, icone)
                    VALUES (:nom, :description, :couleur, :icone)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':nom' => $section['nom'],
                ':description' => $section['description'],
                ':couleur' => $section['couleur'],
                ':icone' => $section['icone']
            ]);

            return true;

        } catch (PDOException $e) {

            throw new Exception(
                "Cannot insert section: " . $e->getMessage()
            );
        }
    }
}
?>