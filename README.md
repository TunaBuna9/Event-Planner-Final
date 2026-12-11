# Events Website

## Database Security
In order protect your database in php my admin, you must set up permissions and credtials. First, within phpmyadmin you must navigate to the database you want to secure and run an sql statement creating a new user with your desired username and password. Save this information as you will need to put those creditials into Xamp.
All database credentials MUST be placed in a folder that is unaccessible to any regular user so it is not delivered with the webpage itself. So, the next step is to create a folder called 'config' within your Xamp files, but not in the folder with the website being delivered to the users. In many setups, the location is often one directory up from 'htdocs'. After the config folder is created, you can input the creditials you created in phpmyadmin, using the format:

    return [
        'host'     => 'localhost, or your webserver type',
        'user'     => 'Your created username',
        'password' => 'your created password',
    ];

Finally, you have to connect your creditials in your Xamp files to your current webproject so that the webside the user sees can use your databse, but securely. To do this, create a new php file within your website's folder and follow this format:

    $config = require dirname($_SERVER['DOCUMENT_ROOT']) . '/config/NAME_OF_CONFIG_FILE.php';

    $dsn = 'mysql:host=' . $config['host'] . ';dbname=DATABASE_NAME';

     $db = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC

    ]);


The information from the config folder will be inserted securely into the matching values, giving secure access without expoding your credentials


## Login & Sessions Note
I included 'session start' on each page, as I felt that having acsess to the default or client side pages were important for an admin. To protect the admin pages, however, I added an aditional admin check and simply opted to reset the admin session on logout.
