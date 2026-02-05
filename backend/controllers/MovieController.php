<?php
require_once 'repositories/MovieRepository.php';

class MovieController {
private $repository;
    public function read() {
        $database = new Database();
        $db = $database->getConnection();
        $repository = new MovieRepository($db);
        
        $movies = $repository->getAll();
        header('Content-Type: application/json');
        echo json_encode($movies);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $repository = new MovieRepository($db);

            $data = [
                'title'        => $_POST['title'] ?? null,
                'description'  => $_POST['description'] ?? null,
                'duration'     => $_POST['duration'] ?? null,
                'release_year' => $_POST['release_year'] ?? null,
                'genre'        => $_POST['genre'] ?? null,
                'director'     => $_POST['director'] ?? null
            ];

            $result = $repository->create($data);

            header('Content-Type: application/json');
            echo json_encode($data);
        }
    }

    public function delete() {
        $database = new Database();
            $db = $database->getConnection();
            $repository = new MovieRepository($db);

        $id = $_GET['id'] ?? null;
        if ($id) {
            $result = $repository->delete($id); 
            header('Content-Type: application/json');
            echo json_encode(['result' => $result]);}
        }

          public function update() {
            $database = new Database();
            $db = $database->getConnection();
            $repository = new MovieRepository($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_GET['id'] ?? null; 
            
            $data = [
                'title'        => $_POST['title'] ?? null,
                'description'  => $_POST['description'] ?? null,
                'duration'     => $_POST['duration'] ?? null,
                'release_year' => $_POST['release_year'] ?? null,
                'genre'        => $_POST['genre'] ?? null,
                'director'     => $_POST['director'] ?? null
            ];

            if ($id) {
                $result = $repository->update($data, $id);
                header('Content-Type: application/json');
                echo json_encode(["result" => $result, "message" => "Film mis à jour"]);
            }
        }
    }
}




//   echo json_encode([
//                 "success" => $success,
//                 "message" => $success ? "Film ajouté avec succès !" : "Erreur PDO"