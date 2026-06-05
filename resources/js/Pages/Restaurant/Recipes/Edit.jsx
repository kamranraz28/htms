import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Edit({ recipe, menuItems = [] }) {
    const { data, setData, errors, processing, put } = useForm({
        menu_item_id: recipe.menu_item_id || '',
        name: recipe.name || '',
        description: recipe.description || '',
        yield_qty: recipe.yield_qty || 1,
        yield_unit: recipe.yield_unit || 'servings',
        preparation_time: recipe.preparation_time || '',
        cooking_time: recipe.cooking_time || '',
        instructions: recipe.instructions || '',
        total_cost: recipe.total_cost || 0,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('restaurant.recipes.update', recipe.id));
    };

    return (
        <AuthenticatedLayout header="Edit Recipe">
            <form onSubmit={handleSubmit} className="max-w-3xl mx-auto space-y-6">
                <Card glass>
                    <CardHeader><CardTitle>Edit Recipe</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Menu Item <span className="text-red-500">*</span></label>
                                <select
                                    value={data.menu_item_id}
                                    onChange={(e) => setData('menu_item_id', e.target.value)}
                                    className="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                                    <option value="">Select menu item</option>
                                    {menuItems.map((item) => (
                                        <option key={item.id} value={item.id}>{item.name}</option>
                                    ))}
                                </select>
                                {errors.menu_item_id && <p className="mt-1 text-xs text-red-500">{errors.menu_item_id}</p>}
                            </div>
                            <Input label="Recipe Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        </div>
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="grid gap-4 sm:grid-cols-2">
                                <Input label="Yield Quantity" type="number" min="1" required value={data.yield_qty} onChange={(e) => setData('yield_qty', e.target.value)} error={errors.yield_qty} />
                                <Input label="Yield Unit" required value={data.yield_unit} onChange={(e) => setData('yield_unit', e.target.value)} error={errors.yield_unit} />
                            </div>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <Input label="Prep Time (min)" type="number" value={data.preparation_time} onChange={(e) => setData('preparation_time', e.target.value)} />
                                <Input label="Cook Time (min)" type="number" value={data.cooking_time} onChange={(e) => setData('cooking_time', e.target.value)} />
                            </div>
                        </div>
                        <Input label="Total Cost ($)" type="number" step="0.01" min="0" required value={data.total_cost} onChange={(e) => setData('total_cost', e.target.value)} error={errors.total_cost} />
                        <Textarea label="Instructions" value={data.instructions} onChange={(e) => setData('instructions', e.target.value)} />
                    </CardContent>
                </Card>

                <div className="flex items-center justify-end gap-3">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>Update Recipe</Button>
                </div>
            </form>
        </AuthenticatedLayout>
    );
}
