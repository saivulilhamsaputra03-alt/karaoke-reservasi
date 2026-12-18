
<?php
class Database
{
    private $db;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "karaoke";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Database Error: " . $e->getMessage());

            throw new RuntimeException(
                "Koneksi database gagal. Periksa XAMPP dan konfigurasi database."
            );
        }
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();
        $data = $query->fetchAll();
        return $data;
    }

    public function getWhere($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);
        $s = "SELECT * FROM $tabel where $setCondition";

        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetchAll();
    }

    public function get($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);
        $s = "SELECT * FROM $tabel where $setCondition limit 1";

        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetch();
    }

    public function countWhere($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $setCondition");
        $query->execute();

        return $query->rowCount();
    }

    public function del($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare("DELETE FROM $tabel WHERE $setCondition");
        $query->execute();

        return $query->rowCount();
    }

    public function insert($table, $data = [])
    {
        try {
            $columnsArray = array_keys($data);
            $columnsString = implode(',', $columnsArray);

            $valuesArray = array_values($data);
            $valuesCount = count($valuesArray);

            $valuesPlaceholder = '';

            for ($i = 0; $i < $valuesCount; $i++) {
                $valuesPlaceholder .= '?,';
            }

            $valuesPlaceholder = rtrim($valuesPlaceholder, ',');

            $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";

            $statement = $this->db->prepare($query);
            $statement->execute($valuesArray);

            return 1;

        } catch (PDOException $e) {
            error_log("Insert failed: " . $e->getMessage());
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $i = 0;
            $setExp = [];

            foreach ($setvals as $key => $value) {
                $setExp[$i] = $key . "='" . $value . "'";
                $i++;
            }

            $setExp = implode(", ", $setExp);

            $a = 0;
            $setCondition = [];

            foreach ($condition as $key => $value) {
                $setCondition[$a] = $key . "='" . $value . "'";
                $a++;
            }

            $setCondition = implode(" AND ", $setCondition);

            $stmt = $this->db->prepare(
                "UPDATE $tabel SET $setExp WHERE $setCondition"
            );

            $stmt->execute();

            return 1;

        } catch (Exception $e) {
            error_log("Update failed: " . $e->getMessage());
            return 0;
        }
    }

    public function resetPasswordByUsernameAndPhone($username, $phone, $newPasswordHash)
    {
        try {
            $check = $this->db->prepare(
                "SELECT id FROM users WHERE user = :user AND no_hp = :no_hp LIMIT 1"
            );

            $check->execute([
                ':user' => $username,
                ':no_hp' => $phone
            ]);

            $account = $check->fetch(PDO::FETCH_ASSOC);

            if (!$account) {
                return 0;
            }

            $stmt = $this->db->prepare(
                "UPDATE users SET pass = :pass WHERE id = :id"
            );

            $stmt->execute([
                ':pass' => $newPasswordHash,
                ':id' => $account['id']
            ]);

            return 1;

        } catch (PDOException $e) {
            error_log('Reset password gagal: ' . $e->getMessage());
            return 0;
        }
    }

    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        $data = $query->fetchAll();

        return $data;
    }
}
?>
