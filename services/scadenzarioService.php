<?php

const ARRAY_RISULTATO_FILTRATO_SCADENZARIO = array("idScadenza", "nome", "data", "dataCreazione");
const NOME_TABELLA_SCADENZARIO = "scadenzario";
const PRIMARY_KEY_SCADENZARIO = "idScadenza";

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getScadenze
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getScadenze')) {
    function getScadenze($pagina)
    {
        verificaValiditaToken();
        $paginaDaEstrarre = ($pagina - 1) * ELEMENTI_PER_PAGINA;


        $sql = "SELECT s.idScadenza, s.nome, s.data, s.dataCreazione FROM " . PREFISSO_TAVOLA . "_" . NOME_TABELLA_SCADENZARIO . " s WHERE 1=1 ORDER BY s.dataCreazione DESC LIMIT :pagina, " . ELEMENTI_PER_PAGINA;

        generaLogSuFile($sql);

        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':pagina', $paginaDaEstrarre, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        return restituisciOggettoFiltrato($result, ARRAY_RISULTATO_FILTRATO_SCADENZARIO);
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: inserisciScadenza
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('inserisciScadenza')) {
    function inserisciScadenza($nome, $data)
    {
        verificaValiditaToken();

        $sql = "INSERT INTO " . PREFISSO_TAVOLA . "_" . NOME_TABELLA_SCADENZARIO . " (nome, data, dataCreazione) VALUES (:nome, :data ,current_timestamp)";


        $conn = apriConnessione();

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':data', $data);
        $stmt->execute();
        $id = $conn->lastInsertId();
        chiudiConnessione($conn);
        return $id;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: eliminaScadenza
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/


if (!function_exists('eliminaScadenza')) {
    function eliminaScadenza($idPrimaryKey)
    {
        verificaValiditaToken();

        $sql = "DELETE FROM " . PREFISSO_TAVOLA . "_" . NOME_TABELLA_SCADENZARIO . " WHERE " . PRIMARY_KEY_SCADENZARIO . " = :" . PRIMARY_KEY_SCADENZARIO . "";

        $conn = apriConnessione();

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":" . PRIMARY_KEY_SCADENZARIO, $idPrimaryKey);
        $stmt->execute();

        chiudiConnessione($conn);
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getScadenzeLimite
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getScadenzeLimite')) {
    function getScadenzeLimite($limite)
    {
        verificaValiditaToken();

        $sql = "SELECT s.idScadenza, s.nome, s.data, s.dataCreazione FROM " . PREFISSO_TAVOLA . "_" . NOME_TABELLA_SCADENZARIO . " s WHERE data <= DATE_ADD(CURDATE(), INTERVAL :limite DAY) ORDER BY s.data ";

        generaLogSuFile($sql);

        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':limite', $limite);
        $stmt->execute();
        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        return restituisciOggettoFiltrato($result, ARRAY_RISULTATO_FILTRATO_SCADENZARIO);
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: eliminaScadenzeLimite
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('eliminaScadenzeLimite')) {
    function eliminaScadenzeLimite($limite)
    {
        verificaValiditaToken();

        $sql = "DELETE FROM " . PREFISSO_TAVOLA . "_" . NOME_TABELLA_SCADENZARIO . " WHERE data <= DATE_SUB(CURDATE(), INTERVAL :limite DAY) ";

        generaLogSuFile($sql);

        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':limite', $limite);
        $stmt->execute();
        chiudiConnessione($conn);

    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getScadenzeLimiteCronJob
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getScadenzeLimiteCronJob')) {
    function getScadenzeLimiteCronJob($limite)
    {

        $sql = "SELECT s.idScadenza, s.nome, s.data, s.dataCreazione FROM " . PREFISSO_TAVOLA . "_" . NOME_TABELLA_SCADENZARIO . " s WHERE data <= DATE_ADD(CURDATE(), INTERVAL :limite DAY) ORDER BY s.data ";

        generaLogSuFile($sql);

        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':limite', $limite);
        $stmt->execute();
        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        return restituisciOggettoFiltrato($result, ARRAY_RISULTATO_FILTRATO_SCADENZARIO);
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: eliminaScadenzeLimiteCronJob
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('eliminaScadenzeLimiteCronJob')) {
    function eliminaScadenzeLimiteCronJob($limite)
    {

        $sql = "DELETE FROM " . PREFISSO_TAVOLA . "_" . NOME_TABELLA_SCADENZARIO . " WHERE data <= DATE_SUB(CURDATE(), INTERVAL :limite DAY) ";

        generaLogSuFile($sql);

        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':limite', $limite);
        $stmt->execute();
        chiudiConnessione($conn);

    }
}