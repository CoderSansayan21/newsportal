import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ArticleForm from '@/Components/Admin/ArticleForm';

export default function Create({ categories, authors, tags }) {
    return (
        <AdminLayout title="New article">
            <Head title="New article" />
            <ArticleForm categories={categories} authors={authors} tags={tags} />
        </AdminLayout>
    );
}