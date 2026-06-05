import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Create({ employees = [] }) {
    const { data, setData, errors, processing, post } = useForm({
        employee_id: '',
        loan_type: 'personal',
        amount: '',
        interest_rate: '',
        total_installments: '',
        installment_amount: '',
        purpose: '',
        notes: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('hr.loans.store'));
    };

    const loanTypes = [
        { value: 'personal', label: 'Personal' }, { value: 'advance', label: 'Advance' },
        { value: 'medical', label: 'Medical' }, { value: 'education', label: 'Education' },
        { value: 'emergency', label: 'Emergency' }, { value: 'other', label: 'Other' },
    ];

    return (
        <AuthenticatedLayout header="New Loan">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>New Loan Application</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Employee" required options={employees.map((e) => ({ value: e.id, label: `${e.name || ''} (${e.employee_code || '#'+e.id})` }))} value={data.employee_id} onChange={(e) => setData('employee_id', e.target.value)} error={errors.employee_id} placeholder="Select employee" />
                        <Select label="Loan Type" options={loanTypes} value={data.loan_type} onChange={(e) => setData('loan_type', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Amount" type="number" step="0.01" required value={data.amount} onChange={(e) => setData('amount', e.target.value)} error={errors.amount} />
                            <Input label="Interest Rate (%)" type="number" step="0.01" value={data.interest_rate} onChange={(e) => setData('interest_rate', e.target.value)} error={errors.interest_rate} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Installments" type="number" required value={data.total_installments} onChange={(e) => setData('total_installments', e.target.value)} error={errors.total_installments} />
                            <Input label="Monthly Installment" type="number" step="0.01" required value={data.installment_amount} onChange={(e) => setData('installment_amount', e.target.value)} error={errors.installment_amount} />
                        </div>
                        <Textarea label="Purpose" value={data.purpose} onChange={(e) => setData('purpose', e.target.value)} />
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Submit</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
