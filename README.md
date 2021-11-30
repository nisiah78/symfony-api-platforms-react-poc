#Symfony & ReactJs
========================
This is a short project about how to use react on symfony with api platforms,



Requirements
------------
   

  * PHP 7.2 or higher;
  * React;
  * PDO-SQLite PHP extension enabled;
  * and the [usual Symfony application requirements][2].
  
  minimum knowledge about typescript and php 7.x also is required for better understanding.

Getting started
------------

```bash
$ git clone https://github.com/nisiah78/symfony-api-platforms-react-poc.git
$ cd symfony-api-platforms-react-poc
```

1 - Create a file called **.env** on the root folder of the project for your personal configuration
2 - Copy paste the content of the **.env.dist** content to the **.env**  

# Run project
-----

On first run :

```bash
$ composer install
or 
$ php bin/console make:install --env=dev
```

then,
unpack .Rar file to /config/jwt.rar if you do have it

or 

generate yours if you are familiar with symfony.
this will be the certificate for the api.

```bash
$ npm install --force
or 
$ php bin/console make:install --env=dev
```
this is to refresh your Js dependencies

On next runs :

to run the php backend api
```bash
$ make start
or
$ php bin/console server:run --env=dev
```

to run the react frontend paired with symfony
```bash
$ npm run watch
```

# Database migrations :
-----
the app is set to be a database first, which means all structure is generated automatically by doctrine Symfony all you need is to follow the command below.

to run the application, you need to create the database schema first :
```bash
$ php bin/console doctrine:database:create --env=dev
$ php bin/console doctrine:schema:create --env=dev
```

then, run fixtures for testing :
```bash
$ php bin/console doctrine:fixtures:load --env=dev
```
validate with *yes*

# More
-----
The project is set to work with encore and webpack for a lightweight application,
so you need to run the following command to have your modification considered :

```bash
$ npm run build
or
$ npm run watch
```


# use http://localhost:8000/api to see the list of all api

Since the project does not have render to add new user, here are 3 available user for test.
username : 
admin

password is admin1324

Unit test

```bash
$ php bin/phpunit
```

for more information about Symfony, check the document below
[1]: https://symfony.com/doc/current/best_practices.html
[2]: https://symfony.com/doc/current/reference/requirements.html
[3]: https://symfony.com/doc/current/cookbook/configuration/web_server_configuration.html
[4]: https://symfony.com/download
