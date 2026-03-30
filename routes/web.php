<?php

declare(strict_types=1);

use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Aula 06.1
Route::get('/create', function () {
    /*$user = DB::insert('INSERT INTO users (name, email, password) VALUES (?, ?, ?)', [
        'teste',
        'test@example.com',
        Hash::make('123'),
    ]);*/
    /*$user = DB::table('users')->insert([
        'name' => 'test2',
        'email' => 'test2@example.com',
        'password' => Hash::make('1234'),
    ]);*/

    // INSERT com 5016 users ativos, ~500ms
    //    $usersToClients = DB::insert('INSERT INTO clients (user_id, name, email) SELECT id, name, email FROM users WHERE active = true');

    // INSERT com 5016 users ativos ELOQUENT, ~17 segundos
    $users = User::query()
        ->where('users.active', true)
        ->select('users.id', 'users.name', 'users.email')
        ->cursor();
    foreach ($users as $user) {
        Client::query()
            ->create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]);
    }
    dump('terminou');
});
// Aula 06.2
Route::get('/read', function () {
    /*$users = DB::select(
        'SELECT id, name, email FROM users WHERE active = :active',
        ['active' => true]
    );*/
    /*$users = DB::table('users')
        ->where('users.active', true)
        ->select('users.id', 'users.name', 'users.email')
        ->get();
    dump($users);

    foreach ($users as $user) {
        echo "<p>#{$user->id} O nome é: {$user->name}</p>";
    }*/

    // SELECT
    // u.id as user_id,
    // u.name as name_user,
    // u.email as email_user,
    // c.id as client_id,
    // c.name as client_name,
    // c.email as client_email
    // FROM users u
    // LEFT JOIN clients c ON u.id = c.user_id
    /*$users = DB::select(
        '
              SELECT
                    u.id as user_id,
                    u.name as name_user,
                    u.email as email_user,
                    c.id as client_id,
                    c.name as client_name,
                    c.email as client_email
                FROM users u
                LEFT JOIN clients c ON u.id = c.user_id
                WHERE u.active = true
        '
    );*/
    // QUERY BUILDER
    // select `users`.`id` as `user_id`, `users`.`name` as `user_name`, `users`.`email` as `user_email`,
    // `clients`.`id` as `client_id`, `clients`.`name` as `client_name`, `clients`.`email` as `client_email`,
    // CASE
    // WHEN clients.id IS NULL THEN 'user' ELSE 'client' END as user_type
    // from `users` left join `clients` on `clients`.`user_id` = `users`.`id`
    $users = DB::table('users')
        ->select([
            'users.id as user_id',
            'users.name as user_name',
            'users.email as user_email',
            'clients.id as client_id',
            'clients.name as client_name',
            'clients.email as client_email',
        ])
        ->selectRaw("
            CASE
                WHEN clients.id IS NULL
                THEN 'user'
                ELSE 'client'
            END as user_type
        ")
        //        ->join('clients', 'clients.user_id', 'users.id')
        ->leftJoin('clients', 'clients.user_id', 'users.id')
        ->get();
    //    dump($users);
    foreach ($users as $user) {
        echo "<p><b>Tipo do Usuário: {$user->user_type}</b> #{$user->user_id} Nome: {$user->user_name} O código de cliente é: {$user->client_id}</p>";
    }
});
// Aula 06.3
Route::get('/update', function () {
    /*$userUpdated = Illuminate\Support\Facades\DB::update(
        'UPDATE users SET name = :name, email = :email WHERE id = :id',
        ['name' => 'wfwef', 'email' => 'conasdf@example.com', 'id' => 3]
    );*/
    $userUpdated = DB::table('users')
        ->where('id', 3)
        ->update([
            'name' => 'werwae',
            'email' => 'asdfjasdfnj@test.com',
        ]);
    dump($userUpdated);
});
// Aula 06.4
Route::get('/delete', function () {
    /*$userDeleted = DB::delete(
        'DELETE FROM users WHERE id = :id',
        [
            'id' => 4,
        ]);*/
    // QUERY BUILDER
    /* $userDeleted = DB::table('users')
         ->delete(id: 5);*/
    // TRUNCATE (limpa a tabela)
    DB::table('clients')->truncate();
    //    dump($userDeleted);
});
// Aula 06.5
