import ReactMarkdown from 'react-markdown';

const components = {
    a: (props) => <a {...props} target="_blank" rel="noopener noreferrer nofollow ugc" />,
};

/** Raw HTML render aagaadhu, so XSS safe. */
export default function Markdown({ children, className = '' }) {
    return (
        <div className={`markdown ${className}`}>
            <ReactMarkdown components={components}>{children ?? ''}</ReactMarkdown>
        </div>
    );
}
