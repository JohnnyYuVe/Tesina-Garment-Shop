<?php 
  ini_set('display_errors', 1);
  session_start();
  error_reporting(E_ALL);
  require_once "12-Funzioni.php";
/* manca da sostituire i link corretti nella pagina e la parte "fetured items" che invece di avere il dato statico, lo pesca direttamente da un file xml */
  $patfile['Home'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/1-Homepage.php";
  $patfile['Account'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/3-Account.php";
  $patfile['Carrello'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/7-Carrello.php";
  $patfile['Preferiti'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/13-Preferiti.php";

?>  



<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
  <?xml version="1.0" encoding="UTF-8"?>


   <head>
    <title>Garments shop</title>
    <!--css della pagina   !-->
    <link rel="stylesheet" href="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_CSS/Homepage.css">
    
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


    <div class="IMG_Container" >

     <img src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_5.jpg" alt="MyImg" class="Img_BG"> 
      <a href="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/2-Catalogo.php" class="center-btn bungee-regular">Shop now</a>
      <p class="text_overlay_BOTTOM_LEFT1 bungee-regular opacity_min"> The Finest Art of Tailoring</p>
      <p class="text_overlay_TOP_LEFT1 bungee-regular opacity_min"> Crafted to Be Unique</p>
      <p class="text_overlay_TOP_LEFT bungee-regular opacity_min"> Where Craft Meets Elegance</p>
      <p class="text_overlay_BOTTOM_LEFT bungee-regular opacity_min"> Your Style, Your Signature</p>

    </div>
    
    <div class="Main_layout">

      <div class="Text_Content">
        <p class="bungee-regular ">Featured products</p> 
      </div>

      <button class="Nav_Button Left_Button" id="scrollLeft" aria-label="Scroll left">&larr;</button>

     <div class="HOT_ITEM_Container element " id="scrollContainer">
      
        <div class="Box_Item">
              <img  src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Item_1.jpg" alt="img articolo">
              <div class="Text_box">
                 <p class="bungee-regular "> nome articolo</p>
              </div>
        </div>

         <div class="Box_Item">
              <img  src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_3.jpg" alt="img articolo">
              <div class="Text_box">
                <p class="bungee-regular "> nome articolo</p>
              </div>
        </div>

         <div class="Box_Item">
              <img  src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_3.jpg" alt="img articolo">
              <div class="Text_box">
                <p class="bungee-regular "> nome articolo</p>
              </div>
        </div>

        <div class="Box_Item">
              <img  src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_3.jpg" alt="img articolo">
              <div class="Text_box">
                <p class="bungee-regular "> nome articolo</p>
              </div>
        </div>

        <div class="Box_Item">
              <img  src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_3.jpg" alt="img articolo">
              <div class="Text_box">
                <p class="bungee-regular "> nome articolo</p>
              </div>
        </div>

        <div class="Box_Item">
              <img  src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_3.jpg" alt="img articolo">
              <div class="Text_box">
                <p class="bungee-regular "> nome articolo</p>
              </div>
        </div>

        <div class="Box_Item">
              <img  src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_3.jpg" alt="img articolo">
              <div class="Text_box">
                <p class="bungee-regular "> nome articolo</p>
              </div>
        </div>
      
      </div>

      <button class="Nav_Button Right_Button" id="scrollRight" aria-label="Scroll right">&rarr;</button>

    </div>

    <div class="Info_Brand_Conteiner">
      
      <div class="Grid_item Item_box1 bungee-regular">
        <h1>About us...</h1>
        <p>La nostra sartoria offre un servizio completo dedicato a chi desidera valorizzare il proprio stile attraverso capi curati nei minimi dettagli. Dalla realizzazione di abiti su misura alle modifiche e riparazioni sartoriali, ogni lavorazione viene eseguita con precisione, professionalità e attenzione alle esigenze del cliente. </br></br>

        Grazie all'esperienza artigianale e alla passione per il mondo della moda, proponiamo soluzioni personalizzate, capaci di unire vestibilità, qualità dei materiali ed eleganza. Ogni cliente viene accompagnato nella scelta di tessuti, modelli e dettagli, per trasformare ogni esigenza in un capo unico, realizzato su misura.
        </p>
      </div>

      <div class="Grid_item Item_box2">
        <img src="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_IMG/Img_6.png" alt="img articolo">
      </div>

      <div class="Grid_item Item_box3 bungee-regular">
        <h1> Our History</h1>
        <p>La storia della nostra sartoria nasce dalla passione per l’arte del cucito e dall’amore per la tradizione artigianale.</br>
        Da sempre, ago e filo accompagnano un percorso fatto di dedizione, creatività e cura dei dettagli, dove ogni tessuto prende forma e ogni capo racconta una storia unica.</br></br>

        Nel tempo, la sartoria è diventata un luogo in cui esperienza e innovazione si incontrano, mantenendo viva la tradizione del lavoro fatto a mano e il valore dell’eleganza su misura.</br>
        Ogni creazione racchiude un sapere prezioso, fatto di gesti sapienti, attenzione e passione.</br>
        </p>   

      </div>


     
    </div>

  <script>
        const container = document.getElementById('scrollContainer');
        const leftBtn = document.getElementById('scrollLeft');
        const rightBtn = document.getElementById('scrollRight');

        // Define how many pixels to jump on each click
        // Adjusting this shifts more or fewer items at once
        const scrollAmount = 300; 

        leftBtn.addEventListener('click', () => {
            container.scrollLeft -= scrollAmount;
        });

        rightBtn.addEventListener('click', () => {
            container.scrollLeft += scrollAmount;
        });
    </script>

  </body>



</html>     


