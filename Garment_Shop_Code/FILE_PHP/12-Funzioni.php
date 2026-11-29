<?php

/*----------------------------------------------------------------------- FUNZIONI GET PER LE VARIE TABELLE XML--------------------------------------------------------------------*/
function GET_USER_INFO( $ARR_USER, $INDEX ){
	
	$Array[0]=strval  ( $ARR_USER->Utente[$INDEX]["Account_ID"] );
	$Array[1]=strval  ( $ARR_USER->Utente[$INDEX]->Credenziali->Nome );
	$Array[2]=strval  ( $ARR_USER->Utente[$INDEX]->Credenziali->Cognome );
	$Array[3]=strval  ( $ARR_USER->Utente[$INDEX]->Credenziali->C_F );
	$Array[4]=strval  ( $ARR_USER->Utente[$INDEX]->Credenziali->Email );
	$Array[5]=strval  ( $ARR_USER->Utente[$INDEX]->Credenziali->Username );
	$Array[6]=strval  ( $ARR_USER->Utente[$INDEX]->Credenziali->Password );
	$Array[7]=strval  ( $ARR_USER->Utente[$INDEX]->Credenziali->Indirizzo );
	$Array[8]=strval  ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Circ_collo );
	$Array[9]=strval  ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Circ_torace );
	$Array[10]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Circ_fianchi );
	$Array[11]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Circ_bicipite );
	$Array[12]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Circ_polso );
	$Array[13]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Circ_coscia );
	$Array[14]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Altezza );
	$Array[15]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Lung_spalla );
	$Array[16]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Lung_manica );
	$Array[17]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Lung_gamba );
	$Array[18]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Cavallo );
	$Array[19]=strval ( $ARR_USER->Utente[$INDEX]->Misure_corpo->Larg_spalla );
	$Array[20]=strval ( $ARR_USER->Utente[$INDEX]->Info_account->Account_liv );
	$Array[21]=strval ( $ARR_USER->Utente[$INDEX]->Info_account->Account_exp );
	$Array[22]=strval ( $ARR_USER->Utente[$INDEX]->Info_account->Account_crediti );

	  return $Array;   
 }




 function GET_ITEM($ARR_ITEM, $INDEX ){

	$Array[0]=strval ( $ARR_ITEM->articolo[$INDEX]["Articolo_ID"] );
	$Array[1]=strval ( $ARR_ITEM->articolo[$INDEX]["Sesso"] );
	$Array[2]=strval ( $ARR_ITEM->articolo[$INDEX]->Nome);
	$Array[3]=strval ( $ARR_ITEM->articolo[$INDEX]->prezzo);
	$Array[4]=strval ( $ARR_ITEM->articolo[$INDEX]->categoria);
	$Array[5]=strval ( $ARR_ITEM->articolo[$INDEX]->descrizione);
	$Array[6]=strval ( $ARR_ITEM->articolo[$INDEX]->sconto);
	$Array[7]=strval ( $ARR_ITEM->articolo[$INDEX]->foto);

return $Array;
 }




 function GET_CART($ARR_CART, $INDEX){
	
	$carrello = $ARR_CART->Carrello[$INDEX];
	$Array[0]=strval ( $ARR_CART->Carrello[$INDEX]["Carrello_ID"] );
	$Array[1]=strval ( $ARR_CART->Carrello[$INDEX]["Cliente_ID"] );
	$Array[2] = []; 

	if (isset($carrello->Articolo_ID)) {
        foreach ($carrello->Articolo_ID as $articolo) {
            $Array[2][] = strval($articolo);
        }
    }

return $Array;	
}



function GET_FAV($ARR_ACQUISTI, $INDEX ){

	$Preferito = $ARR_ACQUISTI->Preferito[$INDEX];
	$Array[0]=strval ( $ARR_ACQUISTI->Preferito[$INDEX]["Carrello_ID"] );
	$Array[1]=strval ( $ARR_ACQUISTI->Preferito[$INDEX]["Cliente_ID"] );
	$Array[2] = []; 

	if (isset($Preferito->Articolo_ID)) {
        foreach ($Preferito->Articolo_ID as $articolo) {
            $Array[2][] = strval($articolo);
        }
    }

return $Array;	
}




function GET_ACQUISTI($ARR_ACQUISTI, $INDEX){

	$aquisti = $ARR_ACQUISTI->Acquisto[$INDEX];
	$Array[0]=strval ( $ARR_ACQUISTI->Acquisto[$INDEX]["Acquisto_ID"] );
	$Array[1]=strval ( $ARR_ACQUISTI->Acquisto[$INDEX]["Cliente_ID"] );
	$Array[2]=strval ( $ARR_ACQUISTI->Acquisto[$INDEX]["Data_Acquisto"] );
	$Array[4]=strval ( $ARR_ACQUISTI->Acquisto[$INDEX]["Stato_pagamento"] );
	$Array[5]=strval ( $ARR_ACQUISTI->Acquisto[$INDEX]["stato_ordine"] );

	$Array[3] = []; 
	if (isset($aquisti->Articolo_ID)) {
        foreach ($aquisti->Articolo_ID as $articolo) {
            $Array[3][] = strval($articolo);
        }
    }

return $Array;	
}




function GET_PRENOTAZIONI($ARR_APPUNTAMENTI, $INDEX){

	$appuntamenti=$ARR_APPUNTAMENTI->appuntamenti[$INDEX];
	$Array[0]=strval ($ARR_APPUNTAMENTI->appuntamenti[$INDEX]["Appuntamenti_ID"]);
	$Array[1]=strval ($ARR_APPUNTAMENTI->appuntamenti[$INDEX]["Cliente_ID"]);
	$Array[2] = [];

	if (isset($appuntamenti->prenotato)) {
		foreach ($appuntamenti->prenotato as $prenotazione) {
		$Array[2][] = [
                        "Data_ID" => strval($prenotazione["Data_ID"]),
                        "stato"   => strval($prenotazione["stato"])
                      ];
		}
	
	}
return $Array;
}



function GET_APPUNTAMENTI($xmlDate, $INDEX, $mesi){

   $dId = (string) $xmlDate->Data['Data_ID'];
   return  (int)$xmlDate->Data[$INDEX]->GG . " " . $mesi[ (int)$xmlDate->Data[$INDEX]->MM ] . " " . (int)$xmlDate->Data[$INDEX]->AAAA;
  
}



/*---------------------------------------------------------------------- FUNZIONI SEARCH PER LE VARIE TABELLE IN BASE ALL'ID DELL'UTENTE XML-------------------------------------------------------------------*/
function SEARCH_USER( $Pass,$Username ){

	/* TRASFORMO IL DOCUMENTO XML IN UN OGGETTO */
	$DOC=simplexml_load_file("http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_XML/File_XML/1-Data_Account.xml") or die("Error: Cannot create object");
	$INDEX_END=count($DOC);
									
		for($INDEX_START=0; $INDEX_START<$INDEX_END; $INDEX_START++){
										
			$ARR_USER=GET_USER_INFO($DOC,$INDEX_START);
			if(strcmp($ARR_USER[5],$Username)==0 && strcmp($ARR_USER[6],$Pass)==0){
				PRINT_USER_INFO( $ARR_USER );
				LOAD_USER( $ARR_USER );
				return 1;
			}
		}
		return 0;				
}




function SEARCH_ITEM($ID_ART){
	/* TRASFORMO IL DOCUMENTO XML IN UN OGGETTO */
	$DOC=simplexml_load_file("http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_XML/File_XML/8-Data_Articolo.xml") or die("Error: Cannot create object");
	$INDEX_END=count($DOC);

	for($INDEX_START=0; $INDEX_START<$INDEX_END; $INDEX_START++){
										
			$ARR_ITEM=GET_ITEM($DOC,$INDEX_START);
			if(strcmp($ARR_ITEM[0],$ID_ART)==0){
				return $ARR_ITEM;
			}
		}
		return 0;				
}




function SEARCH_CART($ID_USER){
	$DOC=simplexml_load_file("http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_XML/File_XML/3-Data_Carrello.xml") or die("Error: Cannot create object");
	$INDEX_END=count($DOC);
	
	for($INDEX_START=0; $INDEX_START<$INDEX_END; $INDEX_START++){							
										$ARR_CART=GET_CART($DOC,$INDEX_START);
																				
										if(strcmp($ARR_CART[1],$ID_USER)==0){
										return $ARR_CART;
										}
	}

 }



function SEARCH_FAV($ID_USER){

	$dateFilePath = dirname(__DIR__). '/FILE_XML/File_XML/9-Data_Preferiti.xml';	
	$DOC=simplexml_load_file($dateFilePath) or die("Error: Cannot create object");
	$INDEX_END=count($DOC);
	
	for($INDEX_START=0; $INDEX_START<$INDEX_END; $INDEX_START++){							
										$ARR_CART=GET_FAV($DOC,$INDEX_START);
																				
										if(strcmp($ARR_CART[1],$ID_USER)==0){
										return $ARR_CART;
										}
	} 
}




function SEARCH_ACQUISTI($ID_USER){
	$DOC=simplexml_load_file("http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_XML/File_XML/5-Data-Storico-Acquisti.xml") or die("Error: Cannot create object");
	$INDEX_END=count($DOC);
	$ARR_AQUISTI= array();
	$IND_SUPP=0;

	for($INDEX_START=0; $INDEX_START<$INDEX_END; $INDEX_START++){							
										
										$ARR_ACQ=GET_ACQUISTI($DOC,$INDEX_START);
										
										if(strcmp($ARR_ACQ[1],$ID_USER)==0){
											$ARR_AQUISTI[$IND_SUPP] = $ARR_ACQ;
											$IND_SUPP++;
										}
	}
	return $ARR_AQUISTI;
}





function SEARCH_PRENOTAZIONI($ID_USER) {
	$DOC=simplexml_load_file("http://localhost/php_program/GarmentShop/Garment_Shop_Code/FILE_XML/File_XML/4-Data_Appuntamenti-Prenotati.xml") or die("Error: Cannot create object");
	$i=0;
    foreach ($ARR_APPUNTAMENTI->appuntamenti as $appuntamenti) {
        	$Array=GET_PRENOTAZIONI($DOC,$i);
        if (strval($Array[1]) === $ID_USER) {            
        	return $Array;	                 
        }
      	$i++;
    }
    
}

/*------------------------------------------------------------------ FUNZIONI DI STAMPA PER LE VARIE TABELLE XML---------------------------------------------------------------*/


 function PRINT_USER_INFO( $ARR_USER ){
	
	echo	$ARR_USER[0]."</br>";

	echo	$ARR_USER[1]."</br>";
	echo	$ARR_USER[2]."</br>";
	echo	$ARR_USER[3]."</br>";
	echo	$ARR_USER[4]."</br>";
	echo	$ARR_USER[5]."</br>";
	echo	$ARR_USER[6]."</br>";
	echo	$ARR_USER[7]."</br>";

	echo	$ARR_USER[8]."</br>";
	echo	$ARR_USER[9]."</br>";
	echo	$ARR_USER[10]."</br>";
	echo	$ARR_USER[11]."</br>";
	echo	$ARR_USER[12]."</br>";
	echo	$ARR_USER[13]."</br>";
	echo	$ARR_USER[14]."</br>";
	echo	$ARR_USER[15]."</br>";
	echo	$ARR_USER[16]."</br>";
	echo	$ARR_USER[17]."</br>";
	echo	$ARR_USER[18]."</br>";
	echo	$ARR_USER[19]."</br>";

	echo	$ARR_USER[20]."</br>";
	echo	$ARR_USER[21]."</br>";
	echo	$ARR_USER[22]."</br></br></br>";  
}




function Print_CART($ARR_CART){
	
	if (isset($carrello)) {
		 	echo "0:". $ARR_CART[0] ."</br>";
			echo "1:". $ARR_CART[1] ."</br>";
        foreach ($carrello[2] as $articolo) {
			echo "2/0:". $ARR_CART[2] ."</br>";
			echo "2/1:". $ARR_CART[2] ."</br>";
        }
    }
}




function LOAD_USER( $ARR_USER ){
	$_SESSION["ACCOUNT_ID"] = $ARR_USER[0];

	$_SESSION['NOME'] = $ARR_USER[1];
	$_SESSION['COGNOME'] = $ARR_USER[2];
	$_SESSION['C_F'] = $ARR_USER[3];
	$_SESSION['EMAIL'] = $ARR_USER[4];
	$_SESSION['USERNAME'] = $ARR_USER[5];
	$_SESSION['PASSWORD'] = $ARR_USER[6];
	$_SESSION['INDIRIZZO'] = $ARR_USER[7];

	$_SESSION['CIRC_COLLO'] = $ARR_USER[8];
	$_SESSION['CIRC_TORACE'] = $ARR_USER[9];
	$_SESSION['CIRC_FIANCHI'] = $ARR_USER[10];
	$_SESSION['CIRC_BICIPITE'] = $ARR_USER[11];
	$_SESSION['CIRC_POLSO'] = $ARR_USER[12];
	$_SESSION['CIRC_COSCIA'] = $ARR_USER[13];
	$_SESSION['ALTEZZA'] = $ARR_USER[14];
	$_SESSION['LUNG_SPALLA'] = $ARR_USER[15];
	$_SESSION['LUNG_MANICA'] = $ARR_USER[16];
	$_SESSION['LUNG_GAMBA'] = $ARR_USER[17];
	$_SESSION['CAVALLO'] = $ARR_USER[18];
	$_SESSION['LARG_SPALLA'] = $ARR_USER[19];

	$_SESSION['ACCOUNT_LIV'] = $ARR_USER[20];
	$_SESSION['ACCOUNT_EXP'] = $ARR_USER[21];
	$_SESSION['ACCOUNT_CREDITI'] = $ARR_USER[22]; 
}

function LOAD_APPUNTAMENTI($xmlDate){
   	$catalogoDate = [];
    $INDEX = 0;

    $mesi = [
          1 => 'Gennaio', 2 => 'Febbraio', 3 => 'Marzo', 4 => 'Aprile',
          5 => 'Maggio', 6 => 'Giugno', 7 => 'Luglio', 8 => 'Agosto',
          9 => 'Settembre', 10 => 'Ottobre', 11 => 'Novembre', 12 => 'Dicembre'
  	];
  	
    foreach ($xmlDate->Data as $data) {
        $dId = (string) $data['Data_ID'];
        $catalogoDate[$dId] = GET_APPUNTAMENTI($xmlDate, $INDEX, $mesi);
        $INDEX++;
    }

    return $catalogoDate;
}


function TERMINATE_USER_SESSION(){
	$_SESSION = array();
	session_destroy();
}

function EDIT_USER( ){ }

function DELETE_USER( ){ }








function EDIT_ITEM( ){ }

function DELETE_ITEM( ){ }











/* questa funzione è stata realizzata tenendo conto che la posizione dell' user nella tabella preferiti e carrello sia lo stesso, se non dovesse essere cosi, tale funzione inserirà l'articolo altrove
   questo problema però viene risolto durante la registrazione dell'utente che alloca tutte le strutture neccessarie;
*/
function MOVE_ART_TO_CART($ID_USER, $ID_ART) {
    $filePath1 = dirname(__DIR__) . '/FILE_XML/File_XML/3-Data_Carrello.xml';
    $filePath2 = dirname(__DIR__) . '/FILE_XML/File_XML/9-Data_Preferiti.xml';

    $xmlfile1 = simplexml_load_file($filePath1) or die("Error: Cannot create object");
    $xmlfile2 = simplexml_load_file($filePath2) or die("Error: Cannot create object");

    // Fixed: Count Preferito in $xmlfile2 instead of $xmlfile1
    $INDEX_END = count($xmlfile2->Preferito);

    for ($INDEX_START = 0; $INDEX_START < $INDEX_END; $INDEX_START++) {
        if (strcmp((string)$xmlfile2->Preferito[$INDEX_START]["Cliente_ID"], (string)$ID_USER) == 0) {
            
            $INDEX_END1 = count($xmlfile2->Preferito[$INDEX_START]->Articolo_ID);
            
            for ($INDEX_START1 = 0; $INDEX_START1 < $INDEX_END1; $INDEX_START1++) {
                $articolo = (string)$xmlfile2->Preferito[$INDEX_START]->Articolo_ID[$INDEX_START1];
                
                if (strcmp(trim($articolo), trim((string)$ID_ART)) == 0) {
                    
                    // Fixed: Use addChild() to append instead of overwriting, plus missing semicolon
                    $xmlfile1->Carrello[$INDEX_START]->addChild('Articolo_ID', trim($articolo));
                    
                    // Remove from Preferiti
                    unset($xmlfile2->Preferito[$INDEX_START]->Articolo_ID[$INDEX_START1]);
                    salvaXmlFormattato($xmlfile2, $filePath2);
                    salvaXmlFormattato($xmlfile1, $filePath1);
                  
                    
                    return 1;
                }
            }
        }
    }
    return 0;
}



function MOVE_ART_TO_PREF($ID_USER, $ID_ART) {
	$filePath1 = dirname(__DIR__) . '/FILE_XML/File_XML/3-Data_Carrello.xml';
	$filePath2 = dirname(__DIR__) . '/FILE_XML/File_XML/9-Data_Preferiti.xml';

	$xmlfile1 = simplexml_load_file($filePath1) or die("Error: Cannot create object");
	$xmlfile2 = simplexml_load_file($filePath2) or die("Error: Cannot create object");

	$INDEX_END = count($xmlfile1->Carrello);

	for ($INDEX_START = 0; $INDEX_START < $INDEX_END; $INDEX_START++) {
	    if (strcmp((string)$xmlfile1->Carrello[$INDEX_START]["Cliente_ID"], (string)$ID_USER) == 0) {
	        
	        $INDEX_END1 = count($xmlfile1->Carrello[$INDEX_START]->Articolo_ID);
	        
	        for ($INDEX_START1 = 0; $INDEX_START1 < $INDEX_END1; $INDEX_START1++) {
	            $articolo = (string)$xmlfile1->Carrello[$INDEX_START]->Articolo_ID[$INDEX_START1];
	            
	            if (strcmp(trim($articolo), trim((string)$ID_ART)) == 0) {
	                
	                $xmlfile2->Preferito[$INDEX_START]->addChild('Articolo_ID', trim($articolo));
	                
	                // Remove from Carrello
	                unset($xmlfile1->Carrello[$INDEX_START]->Articolo_ID[$INDEX_START1]);
	                salvaXmlFormattato($xmlfile1, $filePath1);
	                salvaXmlFormattato($xmlfile2, $filePath2);
	                
	                return 1;
	            }
	        }
	    }
	}
return 0;
}




function REMOVE_ART_TO_CART($ID_USER, $ID_ART) {
    /* TRASFORMO IL DOCUMENTO XML IN UN OGGETTO */
    $filePath = dirname(__DIR__) .'/FILE_XML/File_XML/3-Data_Carrello.xml';
    $DOC=simplexml_load_file($filePath) or die("Error: Cannot create object");
    $INDEX_END = count($DOC->Carrello);

    for ($INDEX_START = 0; $INDEX_START < $INDEX_END; $INDEX_START++) {
        
        if (strcmp((string)$DOC->Carrello[$INDEX_START]["Cliente_ID"], (string)$ID_USER) == 0) {
            $INDEX_END1 = count($DOC->Carrello[$INDEX_START]->Articolo_ID);
            
            for ($INDEX_START1 = 0; $INDEX_START1 < $INDEX_END1; $INDEX_START1++) {
                $articolo = (string)$DOC->Carrello[$INDEX_START]->Articolo_ID[$INDEX_START1];
                
                if (strcmp(trim($articolo), trim((string)$ID_ART)) == 0) {
                    unset($DOC->Carrello[$INDEX_START]->Articolo_ID[$INDEX_START1]);
                    $DOC->asXML($filePath);
                    return 1;
                }
            }
        }
    }

    return 0;
}




function REMOVE_ART_TO_FAV($ID_USER, $ID_ART){ 
$filePath =dirname(__DIR__) .'/FILE_XML/File_XML/9-Data_Preferiti.xml';
$DOC=simplexml_load_file($filePath)or die("Error: Cannot create object");

$INDEX_END = count($DOC->Preferito);

    for ($INDEX_START = 0; $INDEX_START < $INDEX_END; $INDEX_START++) {
        
        if (strcmp((string)$DOC->Preferito[$INDEX_START]["Cliente_ID"], (string)$ID_USER) == 0) {
            $INDEX_END1 = count($DOC->Preferito[$INDEX_START]->Articolo_ID);
            
            for ($INDEX_START1 = 0; $INDEX_START1 < $INDEX_END1; $INDEX_START1++) {
                $articolo = (string)$DOC->Preferito[$INDEX_START]->Articolo_ID[$INDEX_START1];
                
                if (strcmp(trim($articolo), trim((string)$ID_ART)) == 0) {
                    unset($DOC->Preferito[$INDEX_START]->Articolo_ID[$INDEX_START1]);
                    $DOC->asXML($filePath);
                    return 1;
                }
            }
        }
    }

    return 0;
}



function DELETE_CART( ){ }
function DELETE_FAV( ){ }



function ADD_ART_TO_CART($ID_USER, $ID_ART){
	$filePath1 = dirname(__DIR__) . '/FILE_XML/File_XML/3-Data_Carrello.xml';
	$xmlfile1 = simplexml_load_file($filePath1) or die("Error: Cannot create object");
	$INDEX_END = count($xmlfile1->Carrello);

	for ($INDEX_START = 0; $INDEX_START < $INDEX_END; $INDEX_START++) {
	    if (strcmp((string)$xmlfile1->Carrello[$INDEX_START]["Cliente_ID"], (string)$ID_USER) == 0) {
	        $xmlfile1->Carrello[$INDEX_START]->addChild('Articolo_ID', trim((string)$ID_ART));	             	           
	        salvaXmlFormattato($xmlfile1, $filePath1);	                           
	        return 1;
	    }
	}
	
	return 0;
}


function ADD_ART_TO_FAV($ID_USER, $ID_ART){ 
    $filePath2 = dirname(__DIR__) . '/FILE_XML/File_XML/9-Data_Preferiti.xml';
    $xmlfile2 = simplexml_load_file($filePath2) or die("Error: Cannot create object");
    $INDEX_END = count($xmlfile2->Preferito);

    for ($INDEX_START = 0; $INDEX_START < $INDEX_END; $INDEX_START++) {
        if (strcmp((string)$xmlfile2->Preferito[$INDEX_START]["Cliente_ID"], (string)$ID_USER) == 0) {                             
                    $xmlfile2->Preferito[$INDEX_START]->addChild('Articolo_ID', trim((string)$ID_ART));                 
                    salvaXmlFormattato($xmlfile2, $filePath2);
                    return 1;
                }
            }
      
    return 0;
}




/*------------------------------------------------------------------ Gestione eventi dei pulsanti XML---------------------------------------------------------------*/

function aggiornaStatoOrdine($acquistoId) {
	$nuovoStato = "completato";
	$xmlFilePath= dirname(__DIR__) .'/FILE_XML/File_XML/5-Data-Storico-Acquisti.xml';
    if (!file_exists($xmlFilePath)) {
        return false;
    }

    $xml = simplexml_load_file($xmlFilePath);
    if ($xml === false) {
        return false;
    }

    foreach ($xml->Acquisto as $acquisto) {
        // Match the Acquisto_ID attribute
        if ((string)$acquisto['Acquisto_ID'] === $acquistoId) {
            // Update the stato_ordine attribute
            $acquisto['stato_ordine'] = $nuovoStato;
            
            // Save changes back to the XML file
            return $xml->asXML($xmlFilePath) !== false;
        }
    }

    return false; // Acquisto_ID not found
}



// mi serve per riempire la tabella xml data_Lista_Appuntamenti.xml
function Genera_Data_appuntamenti(){
	date_default_timezone_set('Europe/Rome');
	$startDate = new DateTime('today');
	$endDate   = new DateTime((date('Y') + 1) . '-12-31');
	$endDate->modify('+1 day');

	$period = new DatePeriod($startDate, new DateInterval('P1D'), $endDate);

	// 1. Build the XML cleanly with SimpleXMLElement
	$xml = new SimpleXMLElement('<Lista_Appuntamenti/>');

	$counter = 1;
	foreach ($period as $date) {
	    // 1 = Monday, 6 = Saturday (ISO-8601)
	    $dayOfWeek = (int) $date->format('N');
	    if (in_array($dayOfWeek, [6, 7], true)) {
	        continue; // Skip Monday and Saturday
	    }

	    $data = $xml->addChild('Data');
	    $data->addAttribute('Data_ID', 'DT' . str_pad((string)$counter, 3, '0', STR_PAD_LEFT));
	    
	    $data->addChild('GG', $date->format('j'));
	    $data->addChild('MM', $date->format('n'));
	    $data->addChild('AAAA', $date->format('Y'));
    
    $counter++;
	}

	// 2. Format the spacing using DOMDocument (built-in)
	$dom = dom_import_simplexml($xml)->ownerDocument;
	$dom->formatOutput = true;

	// Add blank lines between <Data> blocks
	$formattedXml = str_replace("</Data>\n", "</Data>\n\n", $dom->saveXML());

	// 3. Save to file
	$filePath = __DIR__ . '/lista_appuntamenti.xml';
	file_put_contents($filePath, $formattedXml);

	echo "Saved " . ($counter - 1) . " dates to: " . realpath($filePath);

}



function salvaXmlFormattato($xml, $filePath) {
    $xmlString = $xml->asXML();
    if ($xmlString === false) {
        return false;
    }

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;

    if (!$dom->loadXML($xmlString)) {
        return false;
    }

    return $dom->save($filePath) !== false;
}


function Prenota_Data($dataID,$clienteId, $dataScelta, $xmlfile,$xmlfilepath, $messaggioPrenotazione){
    // PRENOTA UNA NUOVA DATA
    //QUI CONTROLLO SE ALL'INTERNO DEL FILE ESISTE GIà UN RECORD DEDICATO ALL'UTENTE , ALTRIMENTI LA CREO
    $appuntamentoEsistente = null;
    foreach ($xmlfile->appuntamenti as $app) {
              if ((string) $app['Cliente_ID'] === $clienteId) {
                  $appuntamentoEsistente = $app;
                  break;
              }
          }

	if ($appuntamentoEsistente === null) {

            $nextNum = count($xmlfile->appuntamenti) + 1;
            $appuntamentoId = 'AP' . str_pad((string)$nextNum, 3, '0', STR_PAD_LEFT);

            $appuntamentoEsistente = $xmlfile->addChild('appuntamenti');
            $appuntamentoEsistente->addAttribute('Appuntamenti_ID', $appuntamentoId);
            $appuntamentoEsistente->addAttribute('Cliente_ID', $clienteId);
          } 

    $prenotato = $appuntamentoEsistente->addChild('prenotato', ' ');
    $prenotato->addAttribute('Data_ID', $dataID);
    $prenotato->addAttribute('stato', 'in_attesa'); // Tracks confirmation status

    salvaXmlFormattato($xmlfile,$xmlfilepath);
    $messaggioPrenotazione = "Data prenotata (".$dataScelta.") Ricordati di confermarla!";
    
}




function Conferma_Prenota_Data($dataID,$clienteId, $xmlfile,$xmlfilepath, $messaggioPrenotazione){
	// confermo l'appuntamento preso 
	 foreach ($xmlfile->appuntamenti as $app) {
              if ((string) $app['Cliente_ID'] === $clienteId) {
                  foreach ($app->prenotato as $p) {
                      if ((string) $p['Data_ID'] === $dataID) {
                          $p['stato'] = 'confermato';
                          break 2;
                      }
                  }
              }
          }
    salvaXmlFormattato($xmlfile,$xmlfilepath);
    $messaggioPrenotazione = "Appuntamento confermato con successo!";
}

function Annulla_Prenota_Data($dataID,$clienteId, $xmlfile,$xmlfilepath, $messaggioPrenotazione){
	
	foreach ($xmlfile->appuntamenti as $app) {
              if ((string) $app['Cliente_ID'] === $clienteId) {
                  $index = 0;
                  foreach ($app->prenotato as $p) {
                      if ((string) $p['Data_ID'] === $dataID) {
                          unset($app->prenotato[$index]);
                          break 2;
                      }
                      $index++;
                  }
              }
          }

          salvaXmlFormattato($xmlfile,$xmlfilepath);
          $messaggioPrenotazione = "Prenotazione annullata.";
      }


function Crea_ID_USER(){}