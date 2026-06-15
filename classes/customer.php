  <?php
    class customer
    {
        public string $id;
        public string $firstname;
        public string $lastname;
        public string $address;
        public string $zipcode;
        public string $city;
        public string $email;

        public static function findAll(): array
        {
            $conn = Database::start();
            $result = $conn->query("SELECT * FROM customers");
            $customers = [];

            while ($row = $result->fetch_assoc()) {
                $customer = new customer();
                $customer->id = $row['customer_id'];
                $customer->firstname = $row['customer_firstname'];
                $customer->lastname = $row['customer_lastname'];
                $customer->address = $row['customer_address'];
                $customer->zipcode = $row['customer_zipcode'];
                $customer->city = $row['customer_city'];
                $customer->email = $row['customer_email'];
                $customers[] = $customer;
            }

            return $customers;
        }

        public static function find(int $id): ?Customer
        {
            $conn = Database::start();

            $id = (int)$id;
            $query = "SELECT * FROM customers WHERE customer_id = $id";
            $result = $conn->query($query);

            if (!$result) {
                $conn->close();
                return null;
            }

            $row = $result->fetch_assoc();

            if ($row) {
                $customer = new customer();
                $customer->id = $row['customer_id'];
                $customer->firstname = $row['customer_firstname'];
                $customer->lastname = $row['customer_lastname'];
                $customer->address = $row['customer_address'];
                $customer->zipcode = $row['customer_zipcode'];
                $customer->city = $row['customer_city'];
                $customer->email = $row['customer_email'];

                $conn->close();
                return $customer;
            }

            $conn->close();
            return null;
        }
    }
