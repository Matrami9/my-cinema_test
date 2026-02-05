<?php
class MovieRepository {
    private $db;

    public function __construct($db) {
        $this->db = $db; 
    }

    public function getAll() {
        $query = "SELECT * FROM movies";
        $stmt = $this->db->query($query); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
    $sql = "INSERT INTO movies (title, description, duration, release_year, genre, director) 
            VALUES (:title, :description, :duration, :release_year, :genre, :director)";
    $stmt = $this->db->prepare($sql);
    
    return $stmt->execute([
        ':title'        => $data['title'],
        ':description'        => $data['description'],
        ':duration'     => $data['duration'],
        ':release_year' => $data['release_year'],
        ':genre'        => $data['genre'],
        ':director'        => $data['director']
    ]);
    }
        public function delete($id) {
        $query = "DELETE FROM movies WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
        }

        public function update($data, $id) {
    $sql = "UPDATE movies 
            SET title = :title, description = :description, duration = :duration, release_year = :release_year, genre = :genre, director = :director 
            Where id = ?";
    $stmt = $this->db->prepare($sql);
    
    return $stmt->execute([
    ':title'        => $data['title'],
':description'      => $data['description'],
    ':duration'     => $data['duration'],
    ':release_year' => $data['release_year'],
    ':genre'        => $data['genre'],
':director'         => $data['director'],
    ':id'           => $id          

    ]);
    }
}