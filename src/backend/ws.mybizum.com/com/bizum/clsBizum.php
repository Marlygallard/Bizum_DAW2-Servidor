<?php

use LDAP\Result;

class Bizum
{
    private $dbCommand;

    public function __construct($dbCommand)
    {
        $this->dbCommand = $dbCommand;
    }

    private function message(string $usuario, string $texto)
    {
        header("content-type:text/xml");
        $xml = new SimpleXMLElement('<checkUsuario/>');

        if ($usuario !== '') {

            $xml->addChild('destinatario', $usuario);
        }

        $xml->addChild('resultado', $texto);

        return $xml->asXML();
    }


    public function checkuser($ssid, $username)
    {
        if ($username === '') {
            $texto = 'El campo usuario no puede ir vacio';
            echo $this->message($username, $texto);
            return;
        }
        try {
            header('Content-Type: text/xml');

            $result = $this->dbCommand->execute('sp_uc_check_username', array($ssid, $username));

            //Devolvemos el XML en el procedure 
            echo $result;
        } catch (Exception $e) {
            // echo "<span style='color: red;'>⚠️ Error en la validación: " . $e->getMessage() . "</span>";
            $texto = "Error en la validación: " . $e->getMessage();
            echo $this->message($username, $texto);
        }
    }

    public function checkbalance($ssid)
    {
        try {
            // Establecer el encabezado para XML
            header('Content-Type: text/xml');
            $result = $this->dbCommand->execute("sp_uc_check_balance", array($ssid));
            // Mostrar la respuesta XML
            echo $result;
        } catch (Exception $e) {
            // echo "<span style='color: red;'>⚠️ Error en la validación: " . $e->getMessage() . "</span>";
            $texto = "Error en la validación: " . $e->getMessage();
            echo $this->message('', $texto);
        }
    }

    public function checkLastTransaction($ssid)
    {
        try {
            // Establecer el encabezado para XML
            header('Content-Type: text/xml');
            $result = $this->dbCommand->execute('sp_uc_get_last_user_transaction', array($ssid));
            // Mostrar la respuesta XML
            echo $result;
        } catch (Exception $e) {
            // echo "<span style='color: red;'>⚠️ Error en la validación: " . $e->getMessage() . "</span>";
            $texto = "Error en la validación: " . $e->getMessage();
            echo $this->message('', $texto);
        }
    }

    public function getTransactions($ssid)
    {
        try {
            // Establecer el encabezado para XML
            header('Content-Type: text/xml');
            $result = $this->dbCommand->execute('sp_uc_get_user_transactions', array($ssid));
            // Mostrar la respuesta XML
            echo $result;
        } catch (Exception $e) {
            // echo "<span style='color: red;'>⚠️ Error al obtener transacciones: " . $e->getMessage() . "</span>";
            $texto = "Error al obtener transacciones " . $e->getMessage();
            echo $this->message('', $texto);
        }
    }

    public function sendBizum($ssid, $reciever, $amount)
    {
        try {
            // Establecer el encabezado para XML
            header('Content-Type: text/xml');
            $result = $this->dbCommand->execute('sp_uc_send_bizum', array($ssid, $reciever, $amount));
            // Mostrar la respuesta XML
            echo $result;
        } catch (Exception $e) {
            // echo "<span style='color: red;'>⚠️ Error en el envio: " . $e->getMessage() . "</span>";
            $texto = "Error en el envio: " . $e->getMessage();
            echo $this->message('', $texto);
        }
    }

    // public function checkAmountSender($sender,$amount,$action){
    //     $result = $this->dbCommand->execute('CheckAmount', array($sender,$amount,$this->url(),$action));

    //     return $result;
    // }

    // private function __executeTransaction($sender, $reciever, $amount,$pdoObject,$action){

    //     $myBlockchain = new Blockchain($this->dbCommand,$pdoObject);

    //     $transaction1 = new Transaction($this->dbCommand,$sender, $reciever, $amount,$this->url(),$action);

    //     $latestIndex= $myBlockchain->getLatestBlock()->index;
    //     $newBlockId = $latestIndex + 1;

    //     $block = new Block($this->dbCommand,$newBlockId, null, [$transaction1]);

    //     $myBlockchain->addBlock($block);

    //     $myBlockchain->addTransaction($transaction1,$newBlockId);

    //     if ($myBlockchain->isChainValid()) {
    //         //echo "La cadena es correcta! ";

    //         $this->__executeBizum($sender, $reciever, $amount,$action);

    //         return;
    //     } else {
    //         //echo "la cadena NO es correcta!";
    //     }

    // }

    // private function __executeBizum($sender, $reciever, $amount,$action){

    //     $result = $this->dbCommand->execute('sp_wdev_create_bizzum', array($sender,$reciever,$amount,$this->url(),$action));


    //     header('Content-Type: text/xml');
    //     echo $result;
    //     exit;

    // }

    public function viewTransaction($sender, $action)
    {

        $result = $this->dbCommand->execute('ViewUserTransactions', array($sender, $this->url(), $action));

        header('Content-Type: text/xml');
        echo $result;
    }

    public function url()
    {
        // Obtener el protocolo
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';

        // Obtener el host y la URI de la solicitud
        $host = $_SERVER['HTTP_HOST'];
        $requestUri = $_SERVER['REQUEST_URI'];

        // Concatenar todo para obtener la URL completa
        $url = $protocol . '://' . $host . $requestUri;

        return $url;
    }

    public function method()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        return $method;
    }
}
