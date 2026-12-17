<?php

namespace auth;

use appl\Db;

class Model 
{
    protected $db;

    function __construct()
    {
        $this->db = Db::get();
    }

    public function findByEmail($email)
    {
        $sth = $this->db->prepare('SELECT id, email, password_hash, role FROM users WHERE email = :email');
        $sth->execute([':email' => $email]);
        return $sth->fetch();
    }

    public function createUser($email, $password)
    {
        $sth = $this->db->prepare(
            'INSERT INTO users (email, password_hash) VALUES (:email, :hash) RETURNING id, email, role'
        );

        $sth->execute([
            ':email' => $email,
            ':hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return $sth->fetch();
    }
}