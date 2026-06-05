import Form from './Form';
export default function Edit({ table, outlets = [] }) {
    return <Form table={table} outlets={outlets} />;
}
