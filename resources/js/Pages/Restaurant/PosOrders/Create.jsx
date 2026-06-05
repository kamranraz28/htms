import Form from './Form';
export default function Create({ outlets = [], tables = [], menuItems = [] }) {
    return <Form outlets={outlets} tables={tables} menuItems={menuItems} />;
}
