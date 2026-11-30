import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ArticleForm from '@/Components/Admin/ArticleForm';

export default function Edit({ article, categories, authors, tags }) {
    return (
        <AdminLayout title="Edit article">
            <Head title="Edit article" />
            <ArticleForm article={article} categories={categories} authors={authors} tags={tags} />
        </AdminLayout>
    );
}