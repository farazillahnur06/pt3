
<?php

class ProductModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // read all records
    public function readAll() {
        $sql = "SELECT * FROM tbl_products_a220127
                ORDER BY fld_product_num ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // read all unique publishers for the dropdown
    public function readPublishers() {
        $sql = "SELECT DISTINCT fld_product_publisher
                FROM tbl_products_a220127
                WHERE fld_product_publisher IS NOT NULL
                AND TRIM(fld_product_publisher) != ''
                ORDER BY fld_product_publisher ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // read all unique instruments for the dropdown
    public function readInstruments() {
        $sql = "SELECT DISTINCT fld_product_instrument
                FROM tbl_products_a220127
                WHERE fld_product_instrument IS NOT NULL
                AND TRIM(fld_product_instrument) != ''
                ORDER BY fld_product_instrument ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // read all unique difficulty levels for the dropdown
public function readDifficulties() {
    $sql = "SELECT DISTINCT fld_product_difficulty
            FROM tbl_products_a220127
            WHERE fld_product_difficulty IS NOT NULL
            AND TRIM(fld_product_difficulty) != ''
            ORDER BY FIELD(fld_product_difficulty, 'Advanced', 'Intermediate', 'Beginner')";

    $stmt = $this->db->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

    // create a new record
    public function create($data) {
        $sql = "INSERT INTO tbl_products_a220127
                (fld_product_num, fld_product_name, fld_product_price,
                fld_product_publisher, fld_product_instrument,
                fld_product_difficulty, fld_product_quantity,
                fld_product_image)
                VALUES
                (:product_num, :product_name, :product_price,
                :product_publisher, :product_instrument,
                :product_difficulty, :product_quantity,
                :product_image)";

        $stmt = $this->db->prepare($sql);

        $product_num        = $data['product_num'];
        $product_name       = $data['product_name'];
        $product_price      = $data['product_price'];
        $product_publisher  = $data['product_publisher'];
        $product_instrument = $data['product_instrument'];
        $product_difficulty = $data['product_difficulty'];
        $product_quantity   = $data['product_quantity'];
        $product_image      = $data['product_image'] ?? '';

        $stmt->bindValue(':product_num', $product_num, PDO::PARAM_STR);
        $stmt->bindValue(':product_name', $product_name, PDO::PARAM_STR);
        $stmt->bindValue(':product_price', $product_price);
        $stmt->bindValue(':product_publisher', $product_publisher, PDO::PARAM_STR);
        $stmt->bindValue(':product_instrument', $product_instrument, PDO::PARAM_STR);
        $stmt->bindValue(':product_difficulty', $product_difficulty, PDO::PARAM_STR);
        $stmt->bindValue(':product_quantity', $product_quantity, PDO::PARAM_INT);
        $stmt->bindValue(':product_image', $product_image, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // read a single record by ID
    public function readById($id) {
        $sql = "SELECT * FROM tbl_products_a220127
                WHERE fld_product_num = :product_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // update a record
    public function update($data) {
        $sql = "UPDATE tbl_products_a220127
                SET fld_product_num = :new_product_num,
                    fld_product_name = :product_name,
                    fld_product_price = :product_price,
                    fld_product_publisher = :product_publisher,
                    fld_product_instrument = :product_instrument,
                    fld_product_difficulty = :product_difficulty,
                    fld_product_quantity = :product_quantity,
                    fld_product_image = :product_image
                WHERE fld_product_num = :original_product_num";

        $stmt = $this->db->prepare($sql);

        $original_product_num = $data['original_product_num'];
        $new_product_num      = $data['product_num'];
        $product_name         = $data['product_name'];
        $product_price        = $data['product_price'];
        $product_publisher    = $data['product_publisher'];
        $product_instrument   = $data['product_instrument'];
        $product_difficulty   = $data['product_difficulty'];
        $product_quantity     = $data['product_quantity'];
        $product_image        = $data['product_image'] ?? '';

        $stmt->bindValue(':original_product_num', $original_product_num, PDO::PARAM_STR);
        $stmt->bindValue(':new_product_num', $new_product_num, PDO::PARAM_STR);
        $stmt->bindValue(':product_name', $product_name, PDO::PARAM_STR);
        $stmt->bindValue(':product_price', $product_price);
        $stmt->bindValue(':product_publisher', $product_publisher, PDO::PARAM_STR);
        $stmt->bindValue(':product_instrument', $product_instrument, PDO::PARAM_STR);
        $stmt->bindValue(':product_difficulty', $product_difficulty, PDO::PARAM_STR);
        $stmt->bindValue(':product_quantity', $product_quantity, PDO::PARAM_INT);
        $stmt->bindValue(':product_image', $product_image, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // delete a record
    public function delete($id) {
        $sql = "DELETE FROM tbl_products_a220127
                WHERE fld_product_num = :product_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_num', $id, PDO::PARAM_STR);

        return $stmt->execute();
    }
}

?>
