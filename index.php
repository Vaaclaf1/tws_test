<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "form";

$zprava = "";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  echo "Chyba připojení k databázi: " . $e->getMessage();
}

$jmeno = $prijmeni = $rating = $comment = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $rating = test_input($_POST["rating"]);
  $jmeno = test_input($_POST["jmeno"]);
  $prijmeni = test_input($_POST["prijmeni"]);
  $comment = test_input($_POST["comment"]);

  $stmt = $conn->prepare("INSERT INTO komentare (jmeno, prijmeni, rating, text) VALUES (?, ?, ?, ?)");
  $stmt->execute([$jmeno, $prijmeni, $rating, $comment]);
  
  $zprava = "<div class='success'>Děkujeme! Vaše hodnocení bylo úspěšně uloženo.</div>";
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recenze</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Recenze</h2>

    <?= $zprava ?>

    <div class="container">
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            
            <label for="rating">recenze (1-5):</label><br>
            <div style="margin: 10px 0 20px 0;">
                <input type="radio" name="rating" value="1" required> 
                <input type="radio" name="rating" value="2"> 
                <input type="radio" name="rating" value="3"> 
                <input type="radio" name="rating" value="4"> 
                <input type="radio" name="rating" value="5"> 
            </div>

            <label for="jmeno">Jméno</label>
            <input type="text" id="jmeno" name="jmeno" required>

            <label for="prijmeni">Email</label>
            <input type="text" id="email" name="email" required>

            <label for="jmeno">Hra</label>
            <input type="text" id="hra" name="hra" required>

            <label for="comment">Komentář</label>
            <textarea id="comment" name="comment" style="height:100px"></textarea>

            <input type="submit" value="Odeslat recenzi">
        </form>
    </div>

    <h2>Nejnovější recenze</h2>
    <div class="container">
        <?php
        $stmt = $conn->prepare("SELECT * FROM komentare ORDER BY datum DESC");
        $stmt->execute();
        $result = $stmt->fetchAll();

        if (count($result) > 0) {
            foreach($result as $row) {
                $pocet_hvezd = (int)$row["rating"];
                $hvezdicky = str_repeat("★", $pocet_hvezd) . str_repeat("☆", 5 - $pocet_hvezd);
                
                echo "<div class='komentar-box'>";
                echo "<span class='date'>" . date("j.n.Y H:i", strtotime($row["datum"])) . "</span>";
                echo "<strong>" . htmlspecialchars($row["jmeno"] . " " . $row["prijmeni"] . " " . $row["hra"]) . "</strong><br>";
                echo "<div class='stars'>" . $hvezdicky . "</div>";
                
                if(!empty($row["text"])) {
                    echo "<p>" . htmlspecialchars($row["text"]) . "</p>";
                } else {
                    echo "<p style='color: #999; font-style: italic;'>Bez textového komentáře</p>";
                }
                echo "</div>";
            }
        } else {
            echo "<p>Zatím zde nejsou žádné recenze. Buďte první!</p>";
        }
        ?>
    </div>

</body>
</html>