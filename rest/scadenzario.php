<?php

include './importManager.php';
include '../services/scadenzarioService.php';

try {

    switch ($_GET["nomeMetodo"]) {

        case 'getScadenze':

            verificaMetodoHttp("GET");
            $response = getScadenze(recuperaParametroGet("pagina"));
            http_response_code(200);
            exit(json_encode($response));

        case 'getScadenzeLimite':

            verificaMetodoHttp("GET");
            $response = getScadenzeLimite(recuperaParametroGet("limite"));
            http_response_code(200);
            exit(json_encode($response));

        case 'inserisciScadenza':

            verificaMetodoHttp("POST");
            $id = inserisciScadenza(recuperaParametroJsonBody("nome"), recuperaParametroJsonBody("data"));
            http_response_code(200);
            exit(json_encode($id));

        case 'eliminaScadenza':

            verificaMetodoHttp("DELETE");
            eliminaScadenza(recuperaParametroGet("idScadenza"));
            http_response_code(200);
            exit(null);


        default:
            throw new OtterGuardianException(500, "Metodo non implementato");
            exit(null);
    }
} catch (AccessoNonAutorizzatoLoginException $e) {
    httpAccessoNonAutorizzatoLogin();
} catch (AccessoNonAutorizzatoException $e) {
    httpAccessoNonAutorizzato();
} catch (MetodoHttpErratoException $e) {
    httpMetodoHttpErrato();
} catch (ErroreServerException $e) {
    httpErroreServer($e->getMessage());
} catch (OtterGuardianException $e) {
    http_response_code($e->getStatus());
    $oggetto = new stdClass();
    $oggetto->codice = $e->getStatus();
    $oggetto->descrizione = $e->getMessage();
    exit(json_encode($oggetto));
} catch (Exception $e) {
    generaLogSuFile("Errore sconosciuto: " . $e->getMessage());
    httpErroreServer("Errore sconosciuto");
}