import { Link } from 'react-router-dom';
import useDocumentTitle from '../hooks/useDocumentTitle';

export default function NotFound() {
  useDocumentTitle('Page Not Found');
  return (
    <div>
      <h1>Page Not Found</h1>
      <Link to="/"><button>Back to Home</button></Link>
    </div>
  );
}