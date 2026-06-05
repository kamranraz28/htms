import Form from './Form';
export default function Edit({ menuCategory, outlets = [], properties = [] }) {
    return <Form category={menuCategory} outlets={outlets} properties={properties} />;
}
