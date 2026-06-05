import Form from './Form';
export default function Create({ categories = [], outlets = [] }) {
    return <Form categories={categories} outlets={outlets} />;
}
