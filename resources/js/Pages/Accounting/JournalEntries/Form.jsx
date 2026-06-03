import { useState } from 'react';
import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';
import { formatCurrency } from '@/Lib/utils';

export default function Form({ accounts = [] }) {
    const [lines, setLines] = useState([{ account_id: '', description: '', debit: 0, credit: 0 }]);
    const { data, setData, errors, processing, post } = useForm({
        date: new Date().toISOString().split('T')[0],
        reference: '',
        description: '',
    });

    const addLine = () => setLines([...lines, { account_id: '', description: '', debit: 0, credit: 0 }]);
    const removeLine = (i) => { if (lines.length > 1) setLines(lines.filter((_, idx) => idx !== i)); };
    const updateLine = (i, field, value) => { const updated = [...lines]; updated[i][field] = value; setLines(updated); };

    const totalDebit = lines.reduce((s, l) => s + Number(l.debit || 0), 0);
    const totalCredit = lines.reduce((s, l) => s + Number(l.credit || 0), 0);

    const handleSubmit = (e) => {
        e.preventDefault();
        data.lines = lines;
        post(route('accounting.journal-entries.store'));
    };

    return (
        <AuthenticatedLayout header="New Journal Entry">
            <form onSubmit={handleSubmit} className="max-w-4xl mx-auto space-y-6">
                <Card glass>
                    <CardHeader><CardTitle>Journal Entry Details</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Date" type="date" value={data.date} onChange={(e) => setData('date', e.target.value)} />
                            <Input label="Reference" value={data.reference} onChange={(e) => setData('reference', e.target.value)} />
                            <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} className="sm:col-span-3" />
                        </div>
                    </CardContent>
                </Card>
                <Card glass>
                    <CardHeader><CardTitle>Entry Lines</CardTitle></CardHeader>
                    <CardContent className="space-y-3">
                        {lines.map((line, i) => (
                            <div key={i} className="flex items-end gap-2 rounded-lg border p-3 dark:border-gray-800">
                                <Select options={accounts.map((a) => ({ value: a.id, label: `${a.code} - ${a.name}` }))} value={line.account_id} onChange={(e) => updateLine(i, 'account_id', e.target.value)} placeholder="Account" className="flex-[2]" />
                                <Input value={line.description} onChange={(e) => updateLine(i, 'description', e.target.value)} placeholder="Description" className="flex-[2]" />
                                <Input type="number" step="0.01" value={line.debit} onChange={(e) => updateLine(i, 'debit', e.target.value)} placeholder="Debit" className="w-28" />
                                <Input type="number" step="0.01" value={line.credit} onChange={(e) => updateLine(i, 'credit', e.target.value)} placeholder="Credit" className="w-28" />
                                <button type="button" onClick={() => removeLine(i)} className="p-2 text-red-500"><svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                            </div>
                        ))}
                        <Button type="button" variant="outline" size="sm" onClick={addLine}>+ Add Line</Button>
                        <div className="flex justify-end border-t pt-3 mt-3 dark:border-gray-800">
                            <div className="text-right space-y-1">
                                <p className="text-sm">Total Debit: <span className="font-bold">{formatCurrency(totalDebit)}</span></p>
                                <p className="text-sm">Total Credit: <span className="font-bold">{formatCurrency(totalCredit)}</span></p>
                                <p className={`text-xs ${Math.abs(totalDebit - totalCredit) < 0.01 ? 'text-emerald-600' : 'text-red-600'}`}>
                                    {Math.abs(totalDebit - totalCredit) < 0.01 ? 'Balanced' : `Difference: ${formatCurrency(Math.abs(totalDebit - totalCredit))}`}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing || lines.length === 0}>Post Entry</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
