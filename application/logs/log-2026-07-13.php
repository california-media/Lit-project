<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-07-13 05:24:06 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:24:06 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:24:06 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:29:29 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:30:31 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:30:33 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:30:35 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:30:38 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:32:27 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:33:57 --> Severity: Error --> Uncaught mysqli_sql_exception: No such file or directory in /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php:203
Stack trace:
#0 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php(203): mysqli->real_connect('localhost', 'root', '', 'Lit', NULL, NULL, 0)
#1 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/DB_driver.php(402): CI_DB_mysqli_driver->db_connect(false)
#2 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/DB.php(216): CI_DB_driver->initialize()
#3 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/application/third_party/MX/Loader.php(108): DB(Array, NULL)
#4 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/core/Loader.php(1354): MX_Loader->database()
#5 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/core/Loader.php(157): CI_Loader->_ci_autoloader()
#6 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/application/third_party/MX/Loader.php(63): CI_Loader->initialize()
#7 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/core/Controller.php(90): MX_Loader->initialize()
#8 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/application/core/App_Controller.php(11): CI_Controller->__construct()
#9 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/application/core/ClientsController.php(21): App_Controller->__construct()
#10 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/application/controllers/Clients.php(17): ClientsController->__construct()
#11 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/core/CodeIgniter.php(518): Clients->__construct()
#12 /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/index.php(319): require_once('/Applications/X...')
#13 Command line code(7): include('/Applications/X...')
#14 {main}
  thrown /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2026-07-13 05:35:34 --> Severity: error --> Exception: No such file or directory /Applications/XAMPP/xamppfiles/htdocs/Litproject-crm/system/database/drivers/mysqli/mysqli_driver.php 203
