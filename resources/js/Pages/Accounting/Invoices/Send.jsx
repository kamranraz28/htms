import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Send({ invoice }) {
    const { data, setData, errors, processing, post } = useForm({
        email: invoice?.guest?.email || '',
        message: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('accounting.invoices.send', invoice.id));
    };

    return (
        <AuthenticatedLayout header="Send Invoice">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card>
                    <CardHeader><CardTitle>Send Invoice #{invoice.invoice_number || invoice.id}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Email" type="email" required value={data.email} onChange={(e) => setData('email', e.target.value)} error={errors.email} />
                        <Textarea label="Message" value={data.message} onChange={(e) => setData('message', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Send Invoice</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
