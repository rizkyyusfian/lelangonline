# Auksien Online

A native PHP auction prototype. Sellers list an item and close the auction by choosing the highest bidder. Bidders can raise an earlier offer while the listing is open.

![Auksien Online sign-in](docs/desktop.png)

## Try the local demo

Use PHP 8.1+ with MySQLi and mysqlnd, and a local MariaDB or MySQL server on 127.0.0.1 port 3306. Run these commands from the project root. On XAMPP for macOS the mysql client lives in /Applications/XAMPP/xamppfiles/bin. Use your own local account. Password prompts can be left blank only if that is how your local instance is configured.

Create an empty database once using a local administrator. Stop if a database with the same name already exists. Grant your local demo account access only to this database.

```sh
mysql -h 127.0.0.1 -u YOUR_LOCAL_ADMIN -p -e 'CREATE DATABASE p7_lelangonline CHARACTER SET utf8mb4'
mysql -h 127.0.0.1 -u YOUR_LOCAL_ADMIN -p p7_lelangonline < database/mtt_lelangonline.sql
```

Start the demo from Bash. Enter your local demo username and password when prompted. No .env file is needed.

```bash
read -r -p 'Local MySQL username? ' DB_USERNAME
read -rs -p 'Local MySQL password? ' DB_PASSWORD
echo
export DB_USERNAME DB_PASSWORD DB_DATABASE=p7_lelangonline
php database/seed.php
php -S 127.0.0.1:8520 router.php
# After stopping the server
unset DB_PASSWORD DB_USERNAME DB_DATABASE
```

The seeder inserts three fictional accounts with random inaccessible passwords, three illustrated items and six bids. It skips databases with existing users. Only p7_lelangonline accepts the seed. The router blocks HTTP access to SQL, database scripts, version control metadata and unused PHP examples. Always run the demo through the router.

1. [Create a test account](http://127.0.0.1:8520/register.php) and list an item with a unique name, opening price, and JPEG or PNG up to 5 MB.
2. Open a private browser window and register a different bidder. Place an offer and raise it.
3. Return to the seller account, open the item and select the highest offer. Verify the item is marked sold.

<img src="docs/mobile.png" width="265" alt="Sign-in on a phone">

Keep this prototype on loopback. Before deployment, review CSRF protection, file handling and public access to database files. Use synthetic accounts and images.

## Technologies Used
* Language: PHP 8.1+.
* Database: MySQL.
	
### Existing installations

Use PHP 8.1+ with MySQLi and mysqlnd. New accounts use PHP password_hash and password_verify. Passwords must contain 8–72 bytes.
Back up any existing database before switching versions. Widen users.password to VARCHAR(255) before registration. The old nullable salt column is unused. Old SHA-1 credentials no longer authenticate. For retained accounts, verify ownership and issue fresh password hashes through a trusted administrator. Do not import exposed accounts or reuse their passwords. For a demo, start with the empty schema and register synthetic accounts.

## License
This project is licensed under the [MIT License](LICENSE). You are free to use and modify the code as per the terms of the license.

## Author

Muhammad Rizky Yusfian Yusuf ([@rizkyyusfian](https://github.com/rizkyyusfian)). [MIT](LICENSE) covers original contributions only. Third-party assets, datasets and dependencies retain their own terms.
