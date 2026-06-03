import { useState } from 'react';
import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ items = [] }) {
    const [lines, setLines] = useState([{ item_id: '', quantity: 1, estimated_cost: 0 }]);
    const { data, setData, processing, post } = useForm({ date: new Date().toISOString().split('T')[0], notes: '' });

    const addLine = () => setLines([...lines, { item_id: '', quantity: 1, estimated_cost: 0 }]);
    const removeLine = (i) => { if (lines.length > 1) setLines(lines.filter((_, idx) => idx !== i)); };
    const updateLine = (i, field, value) => { const updated = [...lines]; updated[i][field] = value; setLines(updated); };

    const handleSubmit = (e) => {
        e.preventDefault();
        data.lines = lines;
        post(route('inventory.purchase-requisitions.store'));
    };

    return (
        <AuthenticatedLayout header="New Purchase Requisition">
            <form onSubmit={handleSubmit} className="max-w-3xl mx-auto space-y-6">
                <Card glass>
                    <CardHeader><CardTitle>PR Details</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Date" type="date" value={data.date} onChange={(e) => setData('date', e.target.value)} />
                        {lines.map((line, i) => (
                            <div key={i} className="flex items-end gap-2">
                                <Select options={items.map((it) => ({ value: it.id, label: `${it.name} (${it.sku})` }))} value={line.item_id} onChange={(e) => updateLine(i, 'item_id', e.target.value)} placeholder="Select item" className="flex-[2]" />
                                <Input type="number" min="1" value={line.quantity} onChange={(e) => updateLine(i, 'quantity', e.target.value)} placeholder="Qty" className="w-20" />
                                <Input type="number" step="0.01" value={line.estimated_cost} onChange={(e) => updateLine(i, 'estimated_cost', e.target.value)} placeholder="Est. Cost" className="w-28" />
                                <button type="button" onClick={() => removeLine(i)} className="p-2 text-red-500"><svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                            </div>
                        ))}
                        <Button type="button" variant="outline" size="sm" onClick={addLine}>+ Add Item</Button>
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Submit PR</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
