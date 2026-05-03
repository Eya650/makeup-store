<?php
// ============================================================
//  classes/pdo.php  –  Connexion PDO MySQL
// ============================================================

class connexion
{
    public function CNXbase()
    {
        try {
            $dbc = new PDO(
                'mysql:host=localhost;dbname=makeup_store;charset=utf8mb4',
                'root',
                '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            return $dbc;
        } catch (PDOException $e) {
            die('<div style="color:red;padding:20px;">
                <strong>Erreur de connexion à la base de données :</strong><br>
                ' . $e->getMessage() . '
            </div>');
        }
    }
}
?>
