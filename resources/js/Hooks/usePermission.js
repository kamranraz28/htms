import { usePage } from '@inertiajs/react';

export function usePermission() {
    const { auth } = usePage().props;
    const user = auth?.user;
    const permissions = user?.permissions || [];
    const roles = user?.roles || [];

    const can = (permission) => {
        if (user?.is_super_admin) return true;
        return permissions.includes(permission);
    };

    const hasRole = (role) => {
        return roles.includes(role) || user?.is_super_admin;
    };

    const isSuperAdmin = () => {
        return user?.is_super_admin || false;
    };

    return { can, hasRole, isSuperAdmin, permissions, roles, user };
}
