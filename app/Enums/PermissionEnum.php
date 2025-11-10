<?php

namespace App\Enums;

enum PermissionEnum: string
{
    case VIEW_PROFILE = 'view_profile';
    case EDIT_PROFILE = 'edit_profile';

    case VIEW_USERS = 'view users';
    case CREATE_USERS = 'create users';
    case EDIT_USERS = 'edit users';
    case DELETE_USERS = 'delete users';

    case VIEW_ROLES = 'view roles';
    case ASSIGN_ROLES = 'assign roles';
    case BUY_PRODUCTS = 'buy products';
    case MANAGE_ORDERS = 'manage orders';
    case MANAGE_PRODUCTS = 'manage products';
    case MANAGE_CATEGORIES = 'manage categories';
    case MANAGE_DISCOUNTS = 'manage discounts';
    case MANAGE_PAYMENTS = 'manage payments';
    case ADD_PRODUCTS = 'add products';
}
