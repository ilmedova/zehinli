<?php

function is_logged_in(){
    $is_logged_in = auth()->hasUser();
    return $is_logged_in;
}

function get_auth_user_id(){
    $id = auth()->id();
    return $id;
}

function get_auth_user(){
    $user = auth()->user();
    return $user;
}
