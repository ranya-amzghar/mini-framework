<?php

require_once __DIR__ . '/BaseService.php';
require_once dirname(__DIR__) . '/models/Section.php';

class SectionService extends BaseService{
    private Section $model;

    public function __construct(){
        $this->model = new Section();
    }
    // SHOW SECTIONS
    public function listerSections(): array{
        try {

            $sections = $this->model->getSections();
            $result = [];
            foreach ($sections as $section) {
                $result[] = [
                    'id' => $section['id'],
                    'nom' => $section['nom'],
                    'description' => $section['description'],
                    'couleur' => $section['couleur'],
                    'icone' => $section['icone']
                ];
            }
            return $result;

        } catch (Throwable $e) {
            throw new Exception(
                "Service : Erreur lors de l'affichage des sections",
                0,
                $e
            );
        }
    }

    // ADD SECTION
    public function ajouterSection(array $input): array{
        try {
            // GET DATA
            $nom = trim($input['nom'] ?? '');
            $description = trim($input['description'] ?? '');
            $couleur = trim($input['couleur'] ?? '');
            $icone = trim($input['icone'] ?? '');
            // CHECK REQUIRED FIELDS
            if (
                $nom === '' ||
                $description === '' ||
                $couleur === '' ||
                $icone === ''
            ) {
                throw new InvalidArgumentException(
                    "Tous les champs sont obligatoires"
                );
            }
            // VALIDATE NAME
            $this->validateNomLength($nom);
            // CREATE SECTION OBJECT
            $this->model = new Section(
                null,
                $nom,
                $description,
                $couleur,
                $icone
            );
            // INSERT INTO DATABASE
            $result = $this->model->addSection([
                'nom' => $this->model->getNom(),
                'description' => $this->model->getDescription(),
                'couleur' => $this->model->getCouleur(),
                'icone' => $this->model->getIcone()
            ]);
            if (!$result) {

                throw new Exception(
                    "Impossible d'ajouter la section"
                );
            }
            return [
                'success' => true,
                'message' => 'Section ajoutée avec succès'
            ];
        } catch (InvalidArgumentException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new Exception(
                "Service : Erreur lors de l'ajout de la section",
                0,
                $e
            );
        }
    }
}