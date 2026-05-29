<?php

class Database
{
    private static $instance = null;

    public static function connect()
    {
        if(!self::$instance){
            self::$instance = new PDO(
                "mysql:host=localhost; dbname=mvc_crud",
                "root",
                "root"
            );

        self::$instance->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        }
        
        return self::$instance;
    }
}