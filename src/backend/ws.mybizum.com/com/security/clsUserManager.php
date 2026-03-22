<?php

// require_once 'DBCommand.php'; 

class UserManager
{
    private $dbCommand;
    private $url = 'https://script.google.com/macros/s/AKfycbyTQg1kcuv56iRF5_KwLQ5Pjug0RlZ8gLY8Y24cfeBUpR2rHjXPXz0HM223V7xKln7p/exec';

    public function __construct($dbCommand)
    {
        $this->dbCommand = $dbCommand;
    }

    public function register($username, $name, $lastname, $password, $email, $gender, $def_lang)
    {
        if (empty($username) || empty($name) || empty($lastname) || empty($password) || empty($email) || empty($gender) || empty($def_lang)) {
            echo "Todos los campos son obligatorios.";
        } else {
            try {
                $result = $this->dbCommand->execute('sp_user_register', array($username, $name, $lastname, $password, $email, $gender, $def_lang));
                $xml = simplexml_load_string($result);
                if ($xml->head->errors->error->num_error == "0") {
                    $register_code = $this->dbCommand->execute('sp_wdev_get_registercode', array($username, 0));

                    // URL del Web App desplegado en Google Apps Script
                    //url pau
                    // $url = 'https://script.google.com/macros/s/AKfycbzs-WaweIA_cKNVVgqqPmianx7dn4wPI7AflDvM78iUcP8pUoYNh5u5Dg7nBlkofdKu/exec';

                    //url Pol

                    // Parámetros del correo electrónico
                    $destinatario = $email;
                    $asunto = 'Código de registro.';
                    $cuerpo = $name . ', su código de verificación es ' . $register_code . '.';
                    $adjunto = null;

                    // Llamada a la función para enviar el correo
                    enviarCorreo($this->url, $destinatario, $asunto, $cuerpo, $adjunto);
                }
                // Establecer el encabezado para XML
                header('Content-Type: text/xml');

                // Mostrar la respuesta XML
                echo $result;
            } catch (PDOException $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
    }

    public function recoverPasswordEmail($email)
    {
        try {
            $result = $this->dbCommand->execute('sp_wdev_recover_password_email', array($email));
            $xml = simplexml_load_string($result);
            if ($xml->ws_response->head->errors->error->num_error == "0") {
                $username = $xml->USERNAME;
                $recovery_code = $xml->RECOVERY_CODE;

                // URL del Web App desplegado en Google Apps Script
                //url pau
                // $url = 'https://script.google.com/macros/s/AKfycbzs-WaweIA_cKNVVgqqPmianx7dn4wPI7AflDvM78iUcP8pUoYNh5u5Dg7nBlkofdKu/exec';

                //url Pol

                // Parámetros del correo electrónico
                $destinatario = $email;
                $asunto = 'Recuperar contraseña.';
                $cuerpo = $username . ', su código de recuperación de contraseña es ' . $recovery_code . '.';
                $adjunto = null;

                // Llamada a la función para enviar el correo
                enviarCorreo($this->url, $destinatario, $asunto, $cuerpo, $adjunto);
            }
            //Establecer el encabezado para XML
            header('Content-Type: text/xml');

            // Mostrar la respuesta XML
            echo $xml->asXML();
        } catch (PDOException $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function recoverPasswordPIN($email, $pin, $password)
    {
        try {
            $result = $this->dbCommand->execute('sp_wdev_recover_password_pin', array($email, $pin, $password));
            $xml = simplexml_load_string($result);
            //Establecer el encabezado para XML
            header('Content-Type: text/xml');

            // Mostrar la respuesta XML
            echo $xml->asXML();
        } catch (PDOException $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function login($username, $password)
    {
        if (empty($username) || empty($password)) {
            echo "Todos los campos son obligatorios.";
        } else {
            try {
                $result = $this->dbCommand->execute('sp_user_login', array($username, $password));
                $xml = simplexml_load_string($result);
                header('Content-Type: text/xml');
                echo $xml->asXML();
            } catch (PDOException $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
    }

    public function logout($ssid)
    {
        try {
            $result = $this->dbCommand->execute('sp_user_logout', array($ssid));
            $xml = simplexml_load_string($result);
            header('Content-Type: text/xml');
            echo $xml->asXML();
        } catch (PDOException $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function changePassword($ssid, $password, $newpassword)
    {
        try {
            $result = $this->dbCommand->execute('sp_user_change_password', array($ssid, $password, $newpassword));

            // Establecer el encabezado para XML
            header('Content-Type: text/xml');

            // Mostrar la respuesta XML
            echo $result;
        } catch (PDOException $e) {
            $mensaje = 'Error: ' . $e->getMessage();
            echo $mensaje;
            error_log($mensaje);
        }
    }

    public function accountValidate($username, $code)
    {
        if (empty($username) || empty($code)) {
            echo "Todos los campos son obligatorios.";
        } else {
            try {
                $result = $this->dbCommand->execute('sp_user_accountvalidate', array($username, $code));

                // Establecer el encabezado para XML
                header('Content-Type: text/xml');

                // Mostrar la respuesta XML
                echo $result;
            } catch (PDOException $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
    }

    public function listusers($ssid)
    {
        if (empty($ssid)) {
            echo "Todos los campos son obligatorios.";
        } else {
            try {
                $result = $this->dbCommand->execute('sp_list_users2', array($ssid));

                // Establecer el encabezado para XML
                header('Content-Type: text/xml');

                // Mostrar la respuesta XML
                echo $result;
            } catch (PDOException $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
    }

    private function message(string $texto, string $puntuacion = "")
    {
        header("content-type:text/xml");
        $xml = new SimpleXMLElement('<checkPassword/>');

        // CONDICIÓN: Añadir nodo solo si viene puntuacion
        if ($puntuacion !== "") {
            $xml->addChild('puntuacion', $puntuacion);
        }

        $xml->addChild('mejoras', $texto);

        return $xml->asXML();
    }


    public function checkpwd($pwd)
    {
        if (!isset($_GET['pwd'])) {
            $texto = "No se recibió ninguna contraseña.";
            echo $this->message($texto);
            return;
        }
        try {
            header('Content-Type: text/xml');

            $result = $this->dbCommand->execute('sp_check_pwd', array($pwd));

            // El procedure ya devuelve XML estructurado
            echo $result;
        } catch (Exception $e) {
            $texto = "Error en la validación: " . $e->getMessage();
            echo $this->message($texto);
        }
    }


    // public function add_transaction($sender, $receiver, $amount)
    // {
    //     if (empty($sender) || empty($receiver) || empty($amount)) {
    //         echo "Todos los campos son obligatorios.";
    //     } else {
    //         try {
    //             if (!isset($_SESSION["BlockGenesis"])) {
    //                 $this->dbCommand->execute('AddBlock', array(null));
    //                 $_SESSION["BlockGenesis"] = true;
    //                 $_SESSION["id"] = 1;
    //                 $id = $_SESSION["id"];
    //             } else {
    //                 $id = $_SESSION["id"];
    //             }
    //             $this->dbCommand->execute('AddTransaction', array($sender, $receiver, $amount, $id));
    //             $_SESSION["id"]++;

    //         } catch (PDOException $e) {
    //             echo 'Error: ' . $e->getMessage();
    //         }
    //     }
    // }
}
