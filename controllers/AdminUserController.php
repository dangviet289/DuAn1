<?php

require_once './models/User.php';

class AdminUserController
{
    public function list()
    {
        requireAdminAccess();
        $users = UserModel::getAll();
        require_once './views/admin/users/list.php';
    }
}
