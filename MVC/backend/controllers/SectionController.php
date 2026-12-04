
<?php

require_once dirname(__DIR__) . '/services/SectionService.php';

class SectionController {

    private $service;

    public function __construct() {
        $this->service = new SectionService();
    }

    public function handleRequest() {

        header('Content-Type: application/json');

        try {

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                echo json_encode($this->service->listerSections());
            }

            elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->service->ajouterSection($data));
            }

        } catch (Throwable $e) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
?>
