<?php 
  ini_set('display_errors', 1);
  session_start();
  error_reporting(E_ALL);
  require_once "12-Funzioni.php";

  $Array_cart=SEARCH_CART($_SESSION["ACCOUNT_ID"]);
  $patfile['Home'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/1-Homepage.php";
  $patfile['Account'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/3-Account.php";
  $patfile['Carrello'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/7-Carrello.php";
  $patfile['Preferiti'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/13-Preferiti.php";
  
// 2. Check if the cancel button was clicked

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if(isset($_POST['rmv_btn'])){
    // Make sure this matches the exact session variable name you use for the logged-in user
    $idUtente = $_SESSION['ACCOUNT_ID']?? null;
    $idArticolo = $_POST['ID_art'] ?? null;
    if ($idUtente && $idArticolo) {
        REMOVE_ART_TO_CART($idUtente, $idArticolo);
    }

    // Reload the page cleanly so the updated XML is displayed immediately
    header("location:7-Carrello.php");
    exit();
  }

  if(isset($_POST['add_fav_btn'])){
    $idUtente = $_SESSION['ACCOUNT_ID']?? null;
    $idArticolo = $_POST['ID_art'] ?? null;
    if ($idUtente && $idArticolo) {
        MOVE_ART_TO_PREF($idUtente, $idArticolo);
    }
  }  
}

?>  



<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
  <?xml version="1.0" encoding="UTF-8"?>


  <head>
    <title>Garments shop</title>
    <!--css della pagina   !-->
    <link rel="stylesheet" href="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_CSS/Carrello.css">
    
    <!--le righe successive mi servono per importare via link i font e icone presente nei google api !-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

   <link href="https://fonts.googleapis.com/css2?family=Bungee&display=swap" rel="stylesheet">

   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  
  </head>


  <body>

    <div class="Nav_Container">
        <a href="<?php echo $patfile['Home']; ?>" class="Button_Style  bungee-regular" >GARMENT SHOP</a>      
      <nav class="Nav_Links">
        <a href="<?php echo $patfile['Account']; ?>" class="Button_Style  material-symbols-outlined " > account_circle</a>
        <a href="<?php echo $patfile['Preferiti']; ?>" class="Button_Style   material-symbols-outlined" > favorite </a>
        <a href="<?php echo $patfile['Carrello']; ?>" class="Button_Style  material-symbols-outlined" >shopping_cart</a>
      </nav>
    </div>

    <div class="Cart_container bungee-regular">
        <h1>Il tuo carrello</h1>
      
      <?php
        $Totaledovuto=0;

      foreach ($Array_cart[2] as $articolo) {
        $art=SEARCH_ITEM($articolo);
        $Totaledovuto+=(float)$art[3];
      ?>

      <div class="Item_BOX">
        <?php
        /* ogni grid item avrà la sua form incorporata differenziata dall'id dell'articolo cosi quando l'utente vuole aggiungerlo al carrello o tra i preferiti ho la referenza*/
        echo'<form action="7-Carrello.php?id='.$art[0].'"'.'method="POST" id='. $art[0] . '" class="Item_Form">';
        ?>  
        <div class="Info_Item_Conteiner ">
          <img src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/<?php echo $art[7]; ?>" alt="foto articolo">
            <p class="Nome_articolo bungee-regular">  <?php echo $art[2]; ?></p>
            <p class="Prezzo_articolo bungee-regular"><?php echo $art[3];?></p>
            <!-- da ricontrollare a cosa corrispondono!-->
            <input type="hidden" name="ID_art"          value= "<?php echo $art[0];?>">
            <input type="hidden" name="Sesso"           value= "<?php echo $art[0];?>">
            <input type="hidden" name="Categoria_art"   value= "<?php echo $art[1];?>">
            <input type="hidden" name="descrizione"     value= "<?php echo $art[2];?>">
            <input type="hidden" name="Prezzo"          value= "<?php echo $art[3];?>">
          </div>

           <div class="Button_Overlay">
            <button type="submit" name="add_fav_btn" class="Overlay_Btn Remove_Carrello  material-symbols-outlined">Heart_Plus </button> 
            <button type="submit" name="rmv_btn" class="Overlay_Btn Remove_Carrello material-symbols-outlined">cancel</button>
          </div>

        </form>
      </div>
    
      <?php
            }
          echo "Totale dovuto:".$Totaledovuto."</br>";
      ?>
      <button class="Button_Style bungee-regular" onclick="location.href='http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/10-Pagamento.php'">paga</button>
    </div>

  </body>
</html>


