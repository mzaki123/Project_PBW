<?php    
    include 'dbconn.php';
    header('Content-Type: application/json');
    try {
        $keyword = $_GET["keyword"];
        //Code 6
        $sql = "SELECT judul FROM publikasi WHERE judul LIKE :keyword";
        $stmt = $pdo->prepare($sql); 
        $stmt->execute(['keyword'=>"%$keyword%"]); 

         $stmt = $stmt ->fetchAll(PDO::FETCH_ASSOC);      

        if ($stmt) {        
            echo json_encode($stmt);
        }
        else{
            $response[] = array(
                'judul'=>'no suggestion'
            );
            echo json_encode($response);
        } 
        $pdo = NULL;
    }
    catch (PDOException $e) {
        exit("PDO Error: ".$e->getMessage()."<br>");
    }
?>
