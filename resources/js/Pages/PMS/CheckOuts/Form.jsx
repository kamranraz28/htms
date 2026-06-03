import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';
import { formatCurrency } from '@/Lib/utils';

export default function Form({ reservation = {}, extras = [] }) {
    const { data, setData, errors, processing, post } = useForm({
        reservation_id: reservation.id || '',
        checkout_date: new Date().toISOString().split('T')[0],
        checkout_time: new Date().toTimeString().slice(0, 5),
        total_amount: reservation.total || 0,
        paid_amount: reservation.paid || 0,
        extra_charges: extras.reduce((s, e) => s + Number(e.amount || 0), 0),
        discount: 0,
        payment_method: 'cash',
        notes: '',
    });

    const balance = (data.total_amount || 0) + (data.extra_charges || 0) - (data.paid_amount || 0) - (data.discount || 0);

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('pms.check-outs.store'));
    };

    return (
        <AuthenticatedLayout header="Process Check-out">
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Check-out</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                            <div className="grid grid-cols-2 gap-2 text-sm">
                                <span className="text-gray-500">Room Charges:</span><span className="font-medium text-right">{formatCurrency(data.total_amount)}</span>
                                <span className="text-gray-500">Paid:</span><span className="font-medium text-right text-emerald-600">{formatCurrency(data.paid_amount)}</span>
                                <span className="text-gray-500">Extra Charges:</span><span className="font-medium text-right">{formatCurrency(data.extra_charges)}</span>
                                <span className="text-gray-500">Discount:</span><span className="font-medium text-right text-red-600">-{formatCurrency(data.discount)}</span>
                                <span className="text-gray-900 dark:text-white font-bold border-t pt-2">Balance Due:</span>
                                <span className={`font-bold text-right border-t pt-2 ${balance > 0 ? 'text-red-600' : 'text-emerald-600'}`}>{formatCurrency(balance)}</span>
                            </div>
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Check-out Date" type="date" value={data.checkout_date} onChange={(e) => setData('checkout_date', e.target.value)} />
                            <Input label="Check-out Time" type="time" value={data.checkout_time} onChange={(e) => setData('checkout_time', e.target.value)} />
                        </div>
                        <Input label="Discount" type="number" value={data.discount} onChange={(e) => setData('discount', e.target.value)} />
                        <Select label="Payment Method" options={[{ value: 'cash', label: 'Cash' }, { value: 'card', label: 'Card' }, { value: 'upi', label: 'UPI' }, { value: 'bank', label: 'Bank Transfer' }]} value={data.payment_method} onChange={(e) => setData('payment_method', e.target.value)} />
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Process Check-out</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
