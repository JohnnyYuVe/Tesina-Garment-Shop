<?php 
  ini_set('display_errors', 1);
  session_start();
  error_reporting(E_ALL);
  require_once "12-Funzioni.php";

  $patfile['Home'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/1-Homepage.php";
  $patfile['Account'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/3-Account.php";
  $patfile['Carrello'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/7-Carrello.php";
  $patfile['Preferiti'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/13-Preferiti.php";
  $DOC=simplexml_load_file("http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_XML/File_XML/8-Data_Articolo.xml") or die("Error: Cannot create object");
  $INDEX_END=count($DOC);
  $INDEX_START=0;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
      if(isset($_POST['add_art_cart_btn'])){
        $ID_USER=(string) $_SESSION['ACCOUNT_ID'];
        $ID_ART=$_POST['ID_art'];
        ADD_ART_TO_CART($ID_USER, $ID_ART);
      }

      if(isset($_POST['add_art_fav_btn'])){
        $ID_USER=(string) $_SESSION['ACCOUNT_ID'];
        $ID_ART=$_POST['ID_art'];
        ADD_ART_TO_FAV($ID_USER, $ID_ART);
      }
    }
?>  

  

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
  <?xml version="1.0" encoding="UTF-8"?>

   <head>
    <title>Garments shop</title>
    <!--css della pagina   !-->
    <link rel="stylesheet" href="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_CSS/Catalogo.css">
    <!--le righe successive mi servono per importare via link i font e icone presente nei google api !-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bungee&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  </head>

  <body>

    <div class="Nav_Container">
        <a href="<?php echo $patfile['Home']; ?>" class="Button_Style  bungee-regular" >GARMENT SHOP</a>
    
        <nav class="Nav_Filter ">
          <div class="Dropdown_Button_Container"> 
            <button class="Button_Dropdown_link Button_Style bungee-regular">Uomo</button>    
            <!-- menu nascosto visibile solo quando passi con il mouse, sopra al pulsante Uomo!-->
            <div class="Dropdown_Menu Grid_layout">          
              <div>
                <div class="Dropdown_Head">abbigliamento</div>
                <div class="Dropdown_Link">
                  
                  <a href="#">Completi</a>
                  <a href="#">Maglioni</a>
                  <a href="#">giacce</a>
                  <a href="#">cappotti</a>
                </form>
                </div>
              </div>  

              <div>
                <div class="Dropdown_Head">Scarpe</div>
                <div class="Dropdown_Link">
                  <a href="#">Mocassini</a>
                  <a href="#">Stivali</a>
                  <a href="#">Stringate</a>
                </div>
              </div>  

              <div>
                <div class="Dropdown_Head">Accessori</div>
                <div class="Dropdown_Link">
                  <a href="#">Cravatte</a>
                  <a href="#">Cinture</a>
                  <a href="#">Borse</a>
                  <a href="#">aini</a>
                </div>
              </div>

            </div>
          </div>


          <div class="Dropdown_Button_Container"> 
            <button class="Button_Dropdown_link Button_Style bungee-regular">Donna</button>
            <!-- menu nascosto visibile solo quando passi con il mouse, sopra al pulsante Donna!-->    
            <div class="Dropdown_Menu Grid_layout">        
              <div>
                <div class="Dropdown_Head">abbigliamento1</div>
                <div class="Dropdown_Link">
                  <a href="#">Completi</a>
                  <a href="#">Maglioni</a>
                </div>
              </div>  

              <div>
                <div class="Dropdown_Head">Scarpe1</div>
                <div class="Dropdown_Link">
                  <a href="#">T-Shirt</a>
                  <a href="#">Trousers</a>
                  <a href="#">jacket</a>
                  <a href="#">knitted</a>
                </div>
              </div>  

              <div>
                <div class="Dropdown_Head">Accessori1</div>
                <div class="Dropdown_Link">
                  <a href="#">T-Shirt</a>
                  <a href="#">Trousers</a>
                  <a href="#">jacket</a>
                  <a href="#">knitted</a>
                </div>
              </div>

            </div>
          </div>
      </nav>
      <!-- barra di navigazione fisso in alto, questi sono i pulsanti sul lato destro!-->
      <nav class="Nav_Links">
        <a href="<?php echo $patfile['Account']; ?>" class="Button_Style  material-symbols-outlined " > account_circle</a>
        <a href="<?php echo $patfile['Preferiti']; ?>" class="Button_Style   material-symbols-outlined" > favorite </a>
        <a href="<?php echo $patfile['Carrello']; ?>" class="Button_Style  material-symbols-outlined" >shopping_cart</a>
      </nav>
    </div>

  <div class="Main_Conteiner">

  <div class="Nav_Links1">

    <div class="Dropdown_Button_Container1">

        <button class="Button_Dropdown_Filter Button_Style1 bungee-regular">Ordina per</button>
            <div class="Grid_layout1 Dropdown_Menu1"> 
              <div class="Dropdown_Link">
                        <a href="#">Più venduti</a>
                        <a href="#">Ultimi arrivi</a>
                        <a href="#">Prezzo crescente</a>
                        <a href="#">Prezzo decrescente</a>
              </div>
            </div>            
    </div>      
  </div > 

    <div class="Grid_Item_Conteiner">
      
      <?php 
       while($INDEX_START<$INDEX_END){
        $ARR_ITEM=GET_ITEM($DOC,$INDEX_START); 
      ?>
      <div class="Grid_Item">

        <?php 
        /* ogni grid item avrà la sua form incorporata differenziata dall'id dell'articolo cosi quando l'utente vuole aggiungerlo al carrello o tra i preferiti ho la referenza*/
          echo'<form action="2-Catalogo.php?id='.$ARR_ITEM[0].'"'.'method="POST" id='. $ARR_ITEM[0] .'>';
        ?>

          <div class="Button_Overlay"> 
            <button name="add_art_fav_btn"class="Overlay_Btn Add_FAvourite material-symbols-outlined" >favorite</button>
            <button name="add_art_cart_btn" class="Overlay_Btn Add_Carrello material-symbols-outlined">shopping_cart</button>
          </div>

          <img src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/<?php echo $ARR_ITEM[7]; ?>" alt="foto articolo">
            
          <div class="Info_Item_Conteiner ">
            <p class="Nome_articolo bungee-regular">  <?php echo $ARR_ITEM[2]; ?></p>
            <p class="Prezzo_articolo bungee-regular"><?php echo $ARR_ITEM[3];?></p>
            <!-- da ricontrollare a cosa corrispondono!-->
            <input type="hidden" name="ID_art"         value= "<?php echo $ARR_ITEM[0];?>">
            <input type="hidden" name="Sesso"         value= "<?php echo $ARR_ITEM[1];?>">
            <input type="hidden" name="Categoria_art"  value= "<?php echo $ARR_ITEM[4];?>">
            <input type="hidden" name="descrizione"       value= "<?php echo $ARR_ITEM[5];?>">
            <input type="hidden" name="Prezzo"         value= "<?php echo $ARR_ITEM[3];?>">
          </div>

        <?php  
          echo'</form>';                                 
        ?>  
      </div>

      <?php 
      $INDEX_START++;
      }
      ?>

      
    </div>
  <div> 

</body>
















    <!--
        categorie principali
        Uomo/Donna
        Abbigliamento
        Calzature
        Accessori


        ordina per
          Più venduti
          Nuovi Arrivi
          Prezzo Crescente
          Prezzo Decrecente
      


    !-->