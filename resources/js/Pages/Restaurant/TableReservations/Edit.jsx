import Form from './Form';
export default function Edit({ reservation, outlets = [], tables = [] }) {
    return <Form reservation={reservation} outlets={outlets} tables={tables} />;
}
