import { useState } from 'react';
import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ purchaseOrders = [] }) {
    const [lines, setLines] = useState([{ item_id: '', quantity: 0, accepted_quantity: 0, rejected_quantity: 0 }]);
    const { data, setData, processing, post } = useForm({
        purchase_order_id: '', received_date: new Date().toISOString().split('T')[0], notes: '',
    });

    const addLine = () => setLines([...lines, { item_id: '', quantity: 0, accepted_quantity: 0, rejected_quantity: 0 }]);
    const removeLine = (i) => { if (lines.length > 1) setLines(lines.filter((_, idx) => idx !== i)); };
    const updateLine = (i, field, value) => { const updated = [...lines]; updated[i][field] = value; setLines(updated); };

    const handleSubmit = (e) => {
        e.preventDefault();
        data.lines = lines;
        post(route('inventory.grn.store'));
    };

    return (
        <AuthenticatedLayout header="Create GRN">
            <form onSubmit={handleSubmit} className="max-w-3xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Goods Received Note</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Purchase Order" options={purchaseOrders.map((po) => ({ value: po.id, label: po.po_number }))} value={data.purchase_order_id} onChange={(e) => setData('purchase_order_id', e.target.value)} />
                        <Input label="Received Date" type="date" value={data.received_date} onChange={(e) => setData('received_date', e.target.value)} />
                        {lines.map((line, i) => (
                            <div key={i} className="flex items-end gap-2">
                                <Input type="number" value={line.quantity} onChange={(e) => updateLine(i, 'quantity', e.target.value)} placeholder="Ordered Qty" className="w-24" />
                                <Input type="number" value={line.accepted_quantity} onChange={(e) => updateLine(i, 'accepted_quantity', e.target.value)} placeholder="Accepted" className="w-24" />
                                <Input type="number" value={line.rejected_quantity} onChange={(e) => updateLine(i, 'rejected_quantity', e.target.value)} placeholder="Rejected" className="w-24" />
                                <button type="button" onClick={() => removeLine(i)} className="p-2 text-red-500"><svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                            </div>
                        ))}
                        <Button type="button" variant="outline" size="sm" onClick={addLine}>+ Add Line</Button>
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Create GRN</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
