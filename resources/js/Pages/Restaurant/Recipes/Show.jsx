import { Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Badge } from '@/Components/ui/Badge';
import { Button } from '@/Components/ui/Button';

import { Table, TableHeader, TableBody, TableRow, TableHead, TableCell } from '@/Components/ui/Table';

export default function Show({ recipe, costPerUnit = 0 }) {
    return (
        <AuthenticatedLayout header={recipe.name}>
            <div className="max-w-4xl mx-auto space-y-6">
                <div className="flex items-center justify-between">
                    <div>
                        <p className="text-sm text-gray-500 dark:text-gray-400">
                            {recipe.menu_item?.name && <span>Menu Item: <strong>{recipe.menu_item.name}</strong></span>}
                        </p>
                    </div>
                    <div className="flex gap-2">
                        <Link href={`/restaurant/recipes/${recipe.id}/edit`}>
                            <Button variant="outline">Edit</Button>
                        </Link>
                        <Link href="/restaurant/recipes">
                            <Button variant="outline">Back</Button>
                        </Link>
                    </div>
                </div>

                <div className="grid gap-6 sm:grid-cols-4">
                    <Card>
                        <CardHeader className="pb-2"><CardTitle className="text-sm font-medium text-gray-500">Yield</CardTitle></CardHeader>
                        <CardContent><p className="text-2xl font-bold">{recipe.yield_qty} {recipe.yield_unit}</p></CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2"><CardTitle className="text-sm font-medium text-gray-500">Total Cost</CardTitle></CardHeader>
                        <CardContent><p className="text-2xl font-bold">${Number(recipe.total_cost || 0).toFixed(2)}</p></CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2"><CardTitle className="text-sm font-medium text-gray-500">Cost / Unit</CardTitle></CardHeader>
                        <CardContent><p className="text-2xl font-bold">${Number(costPerUnit).toFixed(2)}</p></CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2"><CardTitle className="text-sm font-medium text-gray-500">Selling Price</CardTitle></CardHeader>
                        <CardContent><p className="text-2xl font-bold">${Number(recipe.selling_price || 0).toFixed(2)}</p></CardContent>
                    </Card>
                </div>

                <div className="grid gap-6 sm:grid-cols-2">
                    {recipe.preparation_time && (
                        <Card>
                            <CardHeader className="pb-2"><CardTitle className="text-sm font-medium text-gray-500">Prep Time</CardTitle></CardHeader>
                            <CardContent><p className="text-lg font-semibold">{recipe.preparation_time} min</p></CardContent>
                        </Card>
                    )}
                    {recipe.cooking_time && (
                        <Card>
                            <CardHeader className="pb-2"><CardTitle className="text-sm font-medium text-gray-500">Cook Time</CardTitle></CardHeader>
                            <CardContent><p className="text-lg font-semibold">{recipe.cooking_time} min</p></CardContent>
                        </Card>
                    )}
                </div>

                {recipe.instructions && (
                    <Card>
                        <CardHeader><CardTitle>Instructions</CardTitle></CardHeader>
                        <CardContent><p className="whitespace-pre-wrap text-gray-700 dark:text-gray-300">{recipe.instructions}</p></CardContent>
                    </Card>
                )}

                <Card>
                    <CardHeader><CardTitle>Ingredients ({recipe.ingredients?.length || 0})</CardTitle></CardHeader>
                    <CardContent>
                        {recipe.ingredients?.length > 0 ? (
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>Item</TableHead>
                                        <TableHead>Quantity</TableHead>
                                        <TableHead>Unit</TableHead>
                                        <TableHead>Unit Cost</TableHead>
                                        <TableHead>Total Cost</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {recipe.ingredients.map((ing) => (
                                        <TableRow key={ing.id}>
                                            <TableCell className="font-medium">{ing.inventory_item?.name || ing.inventory_item_id}</TableCell>
                                            <TableCell>{Number(ing.quantity).toFixed(2)}</TableCell>
                                            <TableCell>{ing.unit || '-'}</TableCell>
                                            <TableCell>${Number(ing.unit_cost || 0).toFixed(2)}</TableCell>
                                            <TableCell>${Number(ing.total_cost || 0).toFixed(2)}</TableCell>
                                        </TableRow>
                                    ))}
                                </TableBody>
                            </Table>
                        ) : (
                            <p className="text-gray-500 text-sm">No ingredients defined.</p>
                        )}
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
