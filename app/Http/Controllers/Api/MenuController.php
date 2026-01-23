<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Get menu items based on user permissions.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $menus = [];

        if ($user->can('access-dashboard')) {
            $menus[] = [
                'name' => 'Dashboard',
                'path' => '/dashboard',
                'icon' => 'dashboard',
            ];
        }

        if ($user->can('access-user-management')) {
            $menus[] = [
                'name' => 'User Management',
                'path' => '/users',
                'icon' => 'users',
                'children' => array_filter([
                    $user->can('view-users') ? [
                        'name' => 'Users List',
                        'path' => '/users',
                    ] : null,
                    $user->can('create-user') ? [
                        'name' => 'Add User',
                        'path' => '/users/create',
                    ] : null,
                ]),
            ];
        }

        if ($user->can('access-role-management')) {
            $menus[] = [
                'name' => 'Role Management',
                'path' => '/roles',
                'icon' => 'shield',
                'children' => array_filter([
                    $user->can('view-roles') ? [
                        'name' => 'Roles List',
                        'path' => '/roles',
                    ] : null,
                    $user->can('create-role') ? [
                        'name' => 'Add Role',
                        'path' => '/roles/create',
                    ] : null,
                ]),
            ];
        }

        if ($user->can('access-settings')) {
            $menus[] = [
                'name' => 'Settings',
                'path' => '/settings',
                'icon' => 'settings',
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $menus,
        ]);
    }
}
