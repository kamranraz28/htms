import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ category = null }) {
    const isEdit = !!category;
    const { data, setData, errors, processing, post, put } = useForm({
        name: category?.name || '',
        sort_order: category?.sort_order || 0,
        description: category?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('restaurant.menu-categories.update', category.id));
        else post(route('restaurant.menu-categories.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Category' : 'Add Category'}>
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Menu Category' : 'Add Menu Category'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Category Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Sort Order" type="number" value={data.sort_order} onChange={(e) => setData('sort_order', e.target.value)} />
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update' : 'Create'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
