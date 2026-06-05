import { useForm, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';
import { useState } from 'react';

export default function Create({ menuItems = [] }) {
    const { data, setData, errors, processing, post } = useForm({
        menu_item_id: '',
        name: '',
        description: '',
        yield_qty: 1,
        yield_unit: 'servings',
        preparation_time: '',
        cooking_time: '',
        instructions: '',
        total_cost: 0,
        ingredients: [{ inventory_item_id: '', quantity: 1, unit: '' }],
    });

    const addIngredient = () => {
        setData('ingredients', [...data.ingredients, { inventory_item_id: '', quantity: 1, unit: '' }]);
    };

    const removeIngredient = (index) => {
        if (data.ingredients.length <= 1) return;
        setData('ingredients', data.ingredients.filter((_, i) => i !== index));
    };

    const setIngredient = (index, field, value) => {
        const updated = data.ingredients.map((ing, i) =>
            i === index ? { ...ing, [field]: value } : ing,
        );
        setData('ingredients', updated);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('restaurant.recipes.store'));
    };

    return (
        <AuthenticatedLayout header="Add Recipe">
            <form onSubmit={handleSubmit} className="max-w-3xl mx-auto space-y-6">
                <Card glass>
                    <CardHeader><CardTitle>Recipe Details</CardTitle></CardHeader>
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

                <Card glass>
                    <CardHeader className="flex flex-row items-center justify-between">
                        <CardTitle>Ingredients</CardTitle>
                        <Button type="button" variant="outline" size="sm" onClick={addIngredient}>+ Add Ingredient</Button>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        {data.ingredients.map((ing, index) => (
                            <div key={index} className="flex items-end gap-3 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                <div className="flex-1">
                                    <label className="mb-1.5 block text-xs font-medium text-gray-700 dark:text-gray-300">Item <span className="text-red-500">*</span></label>
                                    <select
                                        value={ing.inventory_item_id}
                                        onChange={(e) => setIngredient(index, 'inventory_item_id', e.target.value)}
                                        className="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                    >
                                        <option value="">Select item</option>
                                        {menuItems.map((item) => (
                                            <option key={item.id} value={item.id}>{item.name}</option>
                                        ))}
                                    </select>
                                </div>
                                <Input label="Qty" type="number" step="0.01" min="0" required value={ing.quantity} onChange={(e) => setIngredient(index, 'quantity', e.target.value)} className="w-24" />
                                <Input label="Unit" required value={ing.unit} onChange={(e) => setIngredient(index, 'unit', e.target.value)} className="w-24" />
                                <Button type="button" variant="destructive" size="sm" onClick={() => removeIngredient(index)} disabled={data.ingredients.length <= 1}>X</Button>
                            </div>
                        ))}
                        {errors.ingredients && <p className="text-xs text-red-500">{errors.ingredients}</p>}
                    </CardContent>
                </Card>

                <div className="flex items-center justify-end gap-3">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>Create Recipe</Button>
                </div>
            </form>
        </AuthenticatedLayout>
    );
}
