<?php 
  ini_set('display_errors', 1);
  session_start();
  error_reporting(E_ALL);
  require_once "12-Funzioni.php";

//DEFINISCO DELLE VARIABILI CHE MI SERVIRANNO PIù AVANTI

  $messaggioPrenotazione = '';
  $appuntamentoEsistente = null;
  $clienteId= (string) $_SESSION['ACCOUNT_ID'];
  $dateFilePath         = dirname(__DIR__). '/FILE_XML/File_XML/2-Data_Lista-Appuntamenti.xml';
  $prenotazioniFilePath = dirname(__DIR__). '/FILE_XML/File_XML/4-Data_Appuntamenti-Prenotati.xml';
  $Arra_aquisti=SEARCH_ACQUISTI($_SESSION["ACCOUNT_ID"]);
  $xmlDate = simplexml_load_file($dateFilePath);
  // Separate bookings into: (1) Current user's bookings, and (2) All taken Data_IDs
  $mieiAppuntamenti = [];
  $tutteDateOccupate = [];
  $catalogoDate = [];
  $catalogoDate =LOAD_APPUNTAMENTI($xmlDate);

  $patfile['Home'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/1-Homepage.php";
  $patfile['Account'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/3-Account.php";
  $patfile['Carrello'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/7-Carrello.php";
  $patfile['Preferiti'] =" http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_PHP/13-Preferiti.php";  
  

// CONTROLLO SE IL FILE APPUNTAMENTI PRENOTAZIONI ESISTE NELLA CARTELLA
 if (file_exists($prenotazioniFilePath)) {
      $xmlPrenotazioni = simplexml_load_file($prenotazioniFilePath);
  } else {
      $xmlPrenotazioni = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><Lista_prenotazioni></Lista_prenotazioni>');
  }

  
  //GESTISCO GLI EVENTI, QUANDO VENGONO PREMUTI DETERMINATI BOTTONI
  if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if(isset($_POST['order_received'])){ 
      aggiornaStatoOrdine($_POST['codice_ordine']); 
    }

    if (isset($_POST['prenota_data'])) { 
      // Prenoto una data disponibile
      $dataId     = trim($_POST['data_id']);
      $dataScelta = htmlspecialchars($_POST['data_formattata']);
      Prenota_Data($dataId,$clienteId,$dataScelta,$xmlPrenotazioni,$prenotazioniFilePath,$messaggioPrenotazione);
    }

    if (isset($_POST['conferma_prenotazione'])) {
    // confermo l'appuntamento preso
    $dataId     = trim($_POST['data_id']);
    Conferma_Prenota_Data($dataId,$clienteId,$xmlPrenotazioni,$prenotazioniFilePath,$messaggioPrenotazione);
    }

    if (isset($_POST['annulla_prenotazione'])) {
    $dataId = trim($_POST['data_id']);
    Annulla_Prenota_Data($dataId,$clienteId, $xmlPrenotazioni,$prenotazioniFilePath, $messaggioPrenotazione);
    }
}



  // Build a lookup map of all dates from lista_appuntamenti.xml (e.g. 'DT001' => '24 Novembre 2026')
  foreach ($xmlPrenotazioni->appuntamenti as $app) {
      $cid = (string) $app['Cliente_ID'];
      foreach ($app->prenotato as $p) {
          $dId = (string) $p['Data_ID'];
          $tutteDateOccupate[] = $dId;
          
            if ($cid === $clienteId) {
                $mieiAppuntamenti[] = [
                    'data_id' => $dId,
                    'data_testo' => $catalogoDate[$dId] ?? $dId,
                    'stato' => (string) ($p['stato'] ?? 'in_attesa')
                ];
            }
      }
  }

?>  

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<?xml version="1.0" encoding="UTF-8"?>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  
  <head>
    <title>Garments shop</title>
    <!--css della pagina   !-->
    <link rel="stylesheet" href="http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_CSS/Account.css">  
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



    <div class="Main_Conteiner">    
      <div class="User_Nav_Bar">
        <!-- Sezione date prenotate dall'utente-->
        <input type="radio" name="Bar_Pages" id="Carrello">
        <label for="Carrello" class="bungee-regular">Appuntamenti</label>
          <div id="content_1" class="Page_content">
            <h1 class="bungee-regular"> I tuoi appuntamenti </h1>
              
              <?php if (!empty($messaggioPrenotazione)): ?>
                    <p class="bungee-regular" style="color: green;"><?php echo $messaggioPrenotazione; ?></p>
                <?php endif; ?>

                <!-- SEZIONE 1: APPUNTAMENTI GIÀ PRENOTATI DALL'UTENTE -->
                <?php 

                if (empty($mieiAppuntamenti)): ?>
                  <p class="bungee-regular">Non hai ancora nessun appuntamento prenotato.</p>
                <?php else: ?>
                  <?php foreach ($mieiAppuntamenti as $mio): ?>
                    <div class="acquisto bungee-regular">
                      <p><strong>Data:</strong> <?php echo htmlspecialchars($mio['data_testo']); ?> (<?php echo htmlspecialchars($mio['data_id']); ?>)</p>
                      <p><strong>Stato:</strong> <?php echo ($mio['stato'] === 'confermato') ? 'Confermato' : 'Da confermare'; ?></p>

                      <div class="acquisto-action" >
                        <?php if ($mio['stato'] !== 'confermato'): ?>
                          
                          <form method="post" action="">
                            <div>
                              <input type="hidden" name="data_id" value="<?php echo htmlspecialchars($mio['data_id']); ?>" />
                              <button type="submit" name="conferma_prenotazione" class="btn-received bungee-regular">
                                Conferma
                              </button>
                            </div>
                          </form>

                        <?php endif; ?>

                        <form method="post" action="">
                          <div>
                            <input type="hidden" name="data_id" value="<?php echo htmlspecialchars($mio['data_id']); ?>" />
                            <button type="submit" name="annulla_prenotazione" class="btn-received1 bungee-regular" style="background-color: #c0392b;">
                              Annulla
                            </button>
                          </div>
                        </form>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
          </div>  

      <!-- Sezione prenota date disponibili-->          
        <input type="radio" name="Bar_Pages" id="Preferiti">
        <label for="Preferiti" class="bungee-regular">Prenota date</label>
          <div id="content_2" class="Page_content">

          <h1 class="bungee-regular">Prenota una nuova data</h1>
            <?php $disponibili = 0; ?>
            <?php foreach ($catalogoDate as $id => $dataLeggibile): ?>
                <?php if (!in_array($id, $tutteDateOccupate, true)): ?>
                    <?php $disponibili++; ?>
                    <div class="acquisto bungee-regular">
                        <span><strong><?= htmlspecialchars($dataLeggibile) ?></strong></span>
                        <form method="post" action="" style="margin: 0;">
                            <input type="hidden" name="data_id" value="<?= htmlspecialchars($id) ?>" />
                            <input type="hidden" name="data_formattata" value="<?php echo htmlspecialchars($dataLeggibile, ENT_QUOTES, 'UTF-8'); ?>" />
                            <button type="submit" name="prenota_data" class="btn-received2 bungee-regular">
                                Prenota
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if ($disponibili === 0): ?>
                <p class="bungee-regular">Nessuna data disponibile al momento.</p>
            <?php endif; ?>
          </div> 



        <!-- Sezione ordini completati -->
        <input type="radio" name="Bar_Pages" id="ordini_completati">
        <label for="ordini_completati" class="bungee-regular">ordini_completati</label>
        <div id="content_3" class="Page_content">

          <?php
            if (empty($Arra_aquisti)) {
                echo "<p>Nessun acquisto trovato per questo utente.</p>";
            } else {
                foreach ($Arra_aquisti as $acquisto) {
                  if(strcmp($acquisto[5],"completato")==0){
          ?>    
                  <div class='acquisto bungee-regular'>
                    <p><strong>Codice di riferimento:</strong>  <?php echo htmlspecialchars($acquisto[0]); ?></p>
                    <p><strong>Data Acquisto:</strong> <?php echo htmlspecialchars($acquisto[2]);  ?></p>
                    <p><strong>Stato pagamento:</strong> <?php echo htmlspecialchars($acquisto[4]);  ?></p>
                    <p><strong>stato Acquisto:</strong> <?php echo htmlspecialchars($acquisto[5]);  ?></p>
            <?php     
                  echo "<p><strong class=bungee-regular>Articoli acquistati:</strong></p>";
                  if (!empty($acquisto[3])) {
                      echo "<ul>";
                      foreach ($acquisto[3] as $articolo_id) {
                          echo "<li>" . htmlspecialchars($articolo_id) . "</li>";
                      }
                      echo "</ul>";
             ?>           
            <?php          
                  } else {
                      echo "<p>Nessun articolo associato.</p>";
                  }
                  echo "</div>";
              }
            }
          }
          ?>     
        </div>



      <!-- Sezione ordini in consegna-->
        <input type="radio" name="Bar_Pages" id="ordini_in_consegna">
        <label for="ordini_in_consegna" class="bungee-regular">ordini in consegna</label>
        <div id="content_4" class="Page_content">

          <?php
            if (empty($Arra_aquisti)) {
                echo "<p>Nessun acquisto trovato per questo utente.</p>";
            } else {
                foreach ($Arra_aquisti as $acquisto) {
                  if(strcmp($acquisto[5],"Incompleto")==0){
          ?>    
                  <div class='acquisto bungee-regular'>
                    <p><strong>Codice di riferimento:</strong>  <?php echo htmlspecialchars($acquisto[0]); ?></p>
                    <p><strong>Data Acquisto:</strong> <?php echo htmlspecialchars($acquisto[2]);  ?></p>
                    <p><strong>Stato pagamento:</strong> <?php echo htmlspecialchars($acquisto[4]);  ?></p>
                    <p><strong>stato Acquisto:</strong> <?php echo htmlspecialchars($acquisto[5]);  ?></p>
            <?php     
                  echo "<p><strong class=bungee-regular>Articoli acquistati:</strong></p>";
                  if (!empty($acquisto[3])) {
                      echo "<ul>";
                      foreach ($acquisto[3] as $articolo_id) {
                          echo "<li>" . htmlspecialchars($articolo_id) . "</li>";
                      }
                      echo "</ul>";
             ?>           
            <?php          
                  } else {
                      echo "<p>Nessun articolo associato.</p>";
                  }
            ?>
                   <div class="acquisto-action">
                        <form method="POST" action="">
                            <input type="hidden" name="codice_ordine" value="<?php echo htmlspecialchars($acquisto[0]); ?>">
                            <button type="submit" name="order_received" class="btn-received bungee-regular">
                                Order Received
                            </button>
                        </form>
                    </div>
                  </div>
                  
           <?php 
                }
              }
            }
          ?>
        </div> 



        <!-- Sezione credenziali dell'utente-->
        <input type="radio" name="Bar_Pages" id="Info_User_Account">
        <label for="Info_User_Account" class="bungee-regular">info user</label>
        <div id="content_5" class="Page_content">
          <div class="user-column bungee-regular">
            <h3>credenziali</h3>
            <p><strong>Nome:</strong> <?php echo $_SESSION['NOME'];?></p>
            <p><strong>Cognome:</strong> <?php echo $_SESSION['COGNOME'];?></p> 
            <p><strong>Cod. fiscale:</strong> <?php echo $_SESSION['C_F'];?></p>  
            <p><strong>Email:</strong> <?php echo $_SESSION['EMAIL'];?></p>
            <p><strong>Username:</strong> <?php echo $_SESSION['USERNAME'];?></p>
            <p><strong>Indirizzo:</strong> <?php echo $_SESSION['INDIRIZZO'];?></p>
          </div>

          <div class="user-column bungee-regular">
            <h3>misure corpo</h3>  
            <p><strong>CIRC_COLLO:</strong> <?php echo $_SESSION['CIRC_COLLO'];?></p>
            <p><strong>CIRC_TORACE:</strong> <?php echo $_SESSION['CIRC_TORACE'];?></p> 
            <p><strong>CIRC_FIANCHI:</strong> <?php echo $_SESSION['CIRC_FIANCHI'];?></p>  
            <p><strong>CIRC_BICIPITE:</strong> <?php echo $_SESSION['CIRC_BICIPITE'];?></p>
            <p><strong>CIRC_POLSO:</strong> <?php echo $_SESSION['CIRC_POLSO'];?></p>
            <p><strong>CIRC_COSCIA:</strong> <?php echo $_SESSION['CIRC_COSCIA'];?></p>
            <p><strong>ALTEZZA:</strong> <?php echo $_SESSION['ALTEZZA'];?></p>
            <p><strong>LUNG_SPALLA:</strong> <?php echo $_SESSION['LUNG_SPALLA'];?></p> 
            <p><strong>LUNG_MANICA:</strong> <?php echo $_SESSION['LUNG_MANICA'];?></p>  
            <p><strong>LUNG_GAMBA:</strong> <?php echo $_SESSION['LUNG_GAMBA'];?></p>
            <p><strong>CAVALLO:</strong> <?php echo $_SESSION['CAVALLO'];?></p>  
            <p><strong>LARG_SPALLA:</strong> <?php echo $_SESSION['LARG_SPALLA'];?></p>
          </div>

          <div class="user-column bungee-regular">
            <h3>account info</h3>  
              <p><strong>Livello:</strong> <?php echo $_SESSION['ACCOUNT_LIV'];?></p>
              <p><strong>EXp:</strong> <?php echo $_SESSION['ACCOUNT_EXP'];?></p> 
              <p><strong>Crediti:</strong> <?php echo $_SESSION['ACCOUNT_CREDITI'];?></p> 
          </div>
        </div>

      </div>
    </div>

  </body>
</html>





