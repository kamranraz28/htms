import Form from './Form';
export default function Edit({ menuItem, categories = [], outlets = [] }) {
    return <Form item={menuItem} categories={categories} outlets={outlets} />;
}
