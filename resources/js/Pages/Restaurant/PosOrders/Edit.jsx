import Form from './Form';
export default function Edit({ posOrder, outlets = [], tables = [], menuItems = [] }) {
    return <Form item={posOrder} outlets={outlets} tables={tables} menuItems={menuItems} />;
}
