import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import MenuItemForm from '@/Components/Forms/MenuItemForm';

export default function Form({ item = null, categories = [], outlets = [] }) {
    return (
        <AuthenticatedLayout header={item ? 'Edit Menu Item' : 'Add Menu Item'}>
            <MenuItemForm item={item} categories={categories} outlets={outlets} />
        </AuthenticatedLayout>
    );
}
