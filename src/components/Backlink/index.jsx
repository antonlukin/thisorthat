import { Link } from 'react-router-dom';
import BackIcon from '../../images/back.svg?react';

import './styles.scss';

const Backlink = function({children}) {
  return (
    <div className="backlink">
      <Link to="/">
        <BackIcon />
      </Link>

      <h1>{children}</h1>
    </div>
  );
}

export default Backlink;