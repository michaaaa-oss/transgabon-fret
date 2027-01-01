\# TRANSGABON FRET : suivi des expéditions



\## Prérequis

XAMPP (PHP 8.2 ou plus, MariaDB), Composer, Symfony CLI, Git.

Extensions PHP : intl, zip.



\## Installation

1\. `git clone https://github.com/michaaaa-oss/transgabon-fret.git`

2\. `cd transgabon-fret`

3\. `composer install`

4\. Créer `.env.local` avec :

&#x20;  `DATABASE\_URL="mysql://root:@127.0.0.1:3306/transgabon\_fret?serverVersion=10.4.32-MariaDB\&charset=utf8mb4"`

5\. Démarrer MySQL dans XAMPP

6\. `php bin/console doctrine:database:create`

7\. `php bin/console doctrine:migrations:migrate`

8\. `php bin/console doctrine:fixtures:load`

9\. `symfony server:start`



\## Comptes de test (mot de passe : password123)

\- Administrateur : admin@transgabon.test

\- Agent : agent@transgabon.test

\- Client : client@transgabon.test



\## Pages et API

\- Suivi public : `/suivi`

\- API : `GET /api/expeditions/{numero}`



\## Tests

`php bin/phpunit`

