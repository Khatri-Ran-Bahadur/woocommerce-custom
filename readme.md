## Update WP Config as local
define( 'WP_ENVIRONMENT_TYPE', 'local' );

## Create Application Password
Go to Users -> Profile -> Application Passwords
Create a new application password
Copy the password
Use it in the API request

## API Request
curl -u "username:application_password" http://localhost/wp-json/myplugin/v1/premium-pages