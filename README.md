was taken from:

-
https://youtu.be/c6FbzmjC6oA?si=l8ASx-anx7Pr5Wcr
- 
https://github.com/happyhaha/laravel-docker


to run docker:

    docker compose up --build -d


if you want to run your migrations () use this command then run 

    docker compose exec php-fpm bash


ih you want to create controllers or any other service (files, controllers, models) use this one:

     docker compose exec php-cli bash


first use one of the above commands to work with php
(but it does not matter to which one you will use - better follor the rules)


or even it's better to use php with this command (user-0 is Admin):

    docker compose exec -u 0 php-cli bash