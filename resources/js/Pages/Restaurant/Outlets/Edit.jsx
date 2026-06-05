import Form from './Form';
export default function Edit({ outlet, properties = [] }) {
    return <Form outlet={outlet} properties={properties} />;
}
