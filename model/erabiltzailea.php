<?php

class Erabiltzailea
{
    public $id;
    public $izena;
    public $abizena;
    public $emaila;
    public $pasahitza;
    public $argazkia;
    public $rol;

    public function __construct($id = null, $izena = null, $abizena = null, $emaila = null, $pasahitza = null, $argazkia = null, $rol = null)
    {
        $this->id        = $id;
        $this->izena     = $izena;
        $this->abizena   = $abizena;
        $this->emaila    = $emaila;
        $this->pasahitza = $pasahitza;
        $this->argazkia  = $argazkia;
        $this->rol       = $rol;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }

    public function getIzena()
    {
        return $this->izena;
    }
    public function setIzena($izena)
    {
        $this->izena = $izena;
    }

    public function getAbizena()
    {
        return $this->abizena;
    }
    public function setAbizena($abizena)
    {
        $this->abizena = $abizena;
    }

    public function getEmaila()
    {
        return $this->emaila;
    }
    public function setEmaila($emaila)
    {
        $this->emaila = $emaila;
    }
    public function getPasahitza()
    {
        return $this->pasahitza;
    }
    public function setPasahitza($pasahitza)
    {
        $this->pasahitza = $pasahitza;
    }

    public function getArgazkia()
    {
        return $this->argazkia;
    }
    public function setArgazkia($argazkia)
    {
        $this->argazkia = $argazkia;
    }

    public function getRol()
    {
        return $this->rol;
    }
    public function setRol($rol)
    {
        $this->rol = $rol;
    }

    public static function login($conn, $emaila, $pasahitza)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $stmt = $conn->prepare("SELECT id, izena, abizena, email, pasahitza, argazkia, rol FROM erabiltzaileak WHERE email = ?");
        $stmt->bind_param("s", $emaila);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($pasahitza, $row["pasahitza"])) {

                $_SESSION['user_id']        = $row['id'];
                $_SESSION['user_izena']     = $row['izena'];
                $_SESSION['user_abizena']   = $row['abizena'];
                $_SESSION['user_email']     = $row['email'];
                $_SESSION['user_pasahitza'] = $row['pasahitza'];
                $_SESSION['user_argazkia']  = $row['argazkia'];
                $_SESSION['user_rol']       = $row['rol'];
                header("Location: /UgarteburuTorlojuak");
                exit;
            } else {
                $error_msg = "Pasahitz okerra.";
            }

        } else {
            $error_msg = "Ez da email hori existitzen.";
        }
        return $error_msg;
    }

    public static function erregistratu($conn, $izena, $abizena, $email, $pasahitza, $argazkia, $rol)
    {
        $stmt = $conn->prepare("INSERT INTO erabiltzaileak (izena, abizena, email, pasahitza, argazkia, rol) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $izena, $abizena, $email, $pasahitza, $argazkia, $rol);

        if ($stmt->execute()) {
            header("Location: /UgarteburuTorlojuak/view/login.php");
            exit();
        } else {
            $error_msg = "Ez da ondo erregistratu.";
        }
        return $error_msg;
    }

    public static function ikusiErabiltzaileak($conn)
    {
        $erabiltzaileak = [];
        $sql            = "SELECT * FROM erabiltzaileak";
        $result         = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $erabiltzailea = new Erabiltzailea(
                    $row['id'],
                    $row['izena'],
                    $row['abizena'],
                    $row['email'],
                    $row['pasahitza'],
                    $row['argazkia'],
                    $row['rol']
                );
                $erabiltzaileak[] = $erabiltzailea;
            }
        }
        return $erabiltzaileak;
    }
    public static function perfila($conn, $id)
    {
        $perfila = [];
        $stmt       = $conn->prepare("SELECT * FROM erabiltzaileak WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $perfil = new Erabiltzailea(
                    $row['id'],
                    $row['izena'],
                    $row['abizena'],
                    $row['email'],
                    $row['pasahitza'],
                    $row['argazkia'],
                    $row['rol']
                );
                $perfila[] = $perfil;
            }
        }
        return $perfila;
    }
    public static function ezabatu($conn, $id)
    {
        $stmt = $conn->prepare("DELETE FROM erabiltzaileak WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea erabiltzailea ezabatzean: " . $stmt->error);
            return false;
        }
    }

    public static function aldatuPerfilaPasahitzGabe($conn, $id, $izena, $abizena, $emaila){
        $stmt = $conn->prepare("UPDATE erabiltzaileak SET izena = ?, abizena = ?, email = ? WHERE id = ?;");
        $stmt->bind_param("sssi", $izena, $abizena, $emaila, $id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea erabiltzailea eguneratzean: " . $stmt->error);
            return false;
        }
    }

    public static function aldatuPerfila($conn, $id, $izena, $abizena, $emaila, $pasahitza){
        $pasahitza_hash = password_hash($pasahitza, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE erabiltzaileak SET izena = ?, abizena = ?, email = ?, pasahitza = ? WHERE id = ?;");
        $stmt->bind_param("ssssi", $izena, $abizena, $emaila, $pasahitza_hash, $id);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Errorea erabiltzailea eguneratzean: " . $stmt->error);
            return false;
        }
    }
}
