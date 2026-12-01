import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import FaqForm from '@/Components/Admin/FaqForm';

export default function Create() { return <AdminLayout title="New FAQ"><Head title="New FAQ" /><FaqForm /></AdminLayout>; }
